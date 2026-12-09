<?php

namespace App\Commands;

use App\Commands\Contracts\Command;
use App\Commands\Contracts\DescribesAdminAction;
use App\Enums\RentalStatus;
use App\Models\RentalRecord;
use BackedEnum;
use Carbon\CarbonInterface;
use Illuminate\Support\Str;

class ForceUpdateRentalCommand implements Command, DescribesAdminAction
# Para permitir administradores alterar alugueres manualmente, sendo esta ação registada
{
    private const ALLOWED_FIELDS = [
        'rental_date',
        'max_return_date',
        'return_date',
        'price',
        'order_status',
        'description',
    ];

    private const FIELD_LABELS = [
        'rental_date' => 'data de início',
        'max_return_date' => 'devolução prevista',
        'return_date' => 'devolução efetiva',
        'price' => 'preço',
        'order_status' => 'estado',
        'description' => 'descrição',
    ];

    private array $diffs = [];

    public function __construct(
        # construir instância com os dados relevantes antes de passar aos restantes serviços
        private RentalRecord $rental,
        private array $changes,
        private string $reason,
    ) {}

    public function execute(): RentalRecord
    {
        $this->rental->loadMissing('client');
        $filtered = array_intersect_key($this->changes, array_flip(self::ALLOWED_FIELDS));

        $before = [];
        foreach (array_keys($filtered) as $field) {
            $before[$field] = $this->formatValue($this->rental->getAttribute($field));
        }

        foreach ($filtered as $field => $value) {
            if ($field === 'order_status' && is_string($value)) {
                $value = RentalStatus::from($value);
            }

            $this->rental->setAttribute($field, $value);
        }

        $this->rental->save();
        $this->rental->refresh();

        $this->diffs = [];
        foreach (array_keys($filtered) as $field) {
            $after = $this->formatValue($this->rental->getAttribute($field));
            if ($before[$field] !== $after) {
                $label = self::FIELD_LABELS[$field] ?? $field;
                $this->diffs[] = "{$label} {$before[$field]}→{$after}";
            }
        }

        return $this->rental;
    }

    public function adminDescription(): string
    # log admin, que inclui a alteração feita
    {
        $clientName = $this->rental->client?->name ?? "cliente #{$this->rental->id_user}";
        $diffText = $this->diffs !== [] ? implode(', ', $this->diffs) : 'sem alterações efetivas';

        return "Forçou alteração do aluguer #{$this->rental->id_record} ({$clientName}). Motivo: {$this->reason} | {$diffText}";
    }

    private function formatValue(mixed $value): string
    {
        if ($value === null) {
            return 'vazio';
        }

        if ($value instanceof RentalStatus) {
            return $value->label();
        }

        if ($value instanceof BackedEnum) {
            return (string) $value->value;
        }

        if ($value instanceof CarbonInterface) {
            return $value->format('d/m/Y');
        }

        return Str::limit((string) $value, 25, '…');
    }
}
