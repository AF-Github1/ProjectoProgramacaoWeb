<?php

namespace App\Builders;

use DomainException;
use App\Models\Client;
use App\Models\Equipment;
use App\Models\Location;
use App\Services\AvailabilityService;
use App\Services\PricingCalculator;
use App\Support\RentalDraft;
use Carbon\Carbon;
use Carbon\CarbonInterface;
use Illuminate\Support\Collection;
use InvalidArgumentException;

class RentalBuilder
{
    private AvailabilityService $availability;

    private PricingCalculator $pricing;

    private ?Client $client = null;

    private Collection $equipment;

    private ?CarbonInterface $from = null;

    private ?CarbonInterface $until = null;

    private ?Location $destination = null;

    private ?string $description = null;

    public function __construct(
        ?AvailabilityService $availability = null,
        ?PricingCalculator $pricing = null,
    ) {
        $this->availability = $availability ?? app(AvailabilityService::class);
        $this->pricing = $pricing ?? app(PricingCalculator::class);
        $this->equipment = collect();
    }

    public static function new(
        ?AvailabilityService $availability = null,
        ?PricingCalculator $pricing = null,
    ): self {
        return new self($availability, $pricing);
    }

    // builder pattern, cada método configura um componente do aluguer e devolve $this
    public function forClient(Client $client): self
    # Adicionar cliente associado
    {
        $this->client = $client;

        return $this;
    }

    public function addEquipment(Equipment $equipment): self
    # adicionar equipamento associado
    {
        $this->equipment = $this->equipment->keyBy('pin')->put($equipment->pin, $equipment)->values();

        return $this;
    }

    public function withEquipment(iterable $equipment): self
    # percorre equipamento, devolve o equipamento com o pin específico
    {
        $items = $this->equipment->keyBy('pin');

        foreach ($equipment as $unit) {
            $items->put($unit->pin, $unit);
        }

        $this->equipment = $items->values();

        return $this;
    }

    public function from(CarbonInterface|string $date): self
    # Verificação por datas, a partir de X data
    {
        $this->from = $date instanceof CarbonInterface ? $date->copy() : Carbon::parse($date);

        return $this;
    }

    public function until(CarbonInterface|string $date): self
    # Verificação por datas, até Y data
    {
        $this->until = $date instanceof CarbonInterface ? $date->copy() : Carbon::parse($date);

        return $this;
    }

    public function deliverTo(?Location $location): self
    # Destino entrega
    {
        $this->destination = $location;

        return $this;
    }

    public function withDescription(?string $description): self
    # Descrição equipamento
    {
        $this->description = $description;

        return $this;
    }

    public function build(): RentalDraft
    # validação e mensagens de erro caso pedido não corretamente preenchido
    {
        if ($this->client === null) {
            throw new InvalidArgumentException('O cliente é obrigatório para criar um aluguer.');
        }

        if ($this->equipment->isEmpty()) {
            throw new InvalidArgumentException('Selecione pelo menos um equipamento para o aluguer.');
        }

        if ($this->from === null || $this->until === null) {
            throw new InvalidArgumentException('As datas de início e devolução são obrigatórias.');
        }

        $from = $this->from->copy()->startOfDay();
        $until = $this->until->copy()->startOfDay();

        if ($from->lessThan(now()->startOfDay())) {
            throw new InvalidArgumentException('A data de início do aluguer não pode ser anterior a hoje.');
        }

        if ($until->lessThan($from)) {
            throw new InvalidArgumentException('A data de devolução deve ser igual ou posterior à data de início.');
        }

        if ($this->destination !== null) {
            $isOwnedWorksite = $this->destination->type === 'worksite'
                && (int) $this->destination->id_user === (int) $this->client->id_user;

            if (! $isOwnedWorksite) {
                throw new InvalidArgumentException('O local de entrega deve ser uma obra pertencente ao cliente.');
            }
        }

        $unavailablePins = [];
        foreach ($this->equipment as $unit) {
            if (! $this->availability->isAvailable($unit, $from, $until)) {
                $unavailablePins[] = (int) $unit->pin;
            }
        }

        if ($unavailablePins !== []) {
            throw new DomainException(
                'Um ou mais equipamentos selecionados não estão disponíveis para o período indicado (PIN: '.implode(', ', $unavailablePins).').'
            );
        }

        $this->equipment->each(fn (Equipment $unit) => $unit->loadMissing(['specification', 'location']));

        $quote = $this->pricing->quote($this->equipment, $from, $until, $this->destination);

        return new RentalDraft( # devolução de objecto criado
            client: $this->client,
            equipment: $this->equipment,
            from: $from,
            until: $until,
            destination: $this->destination,
            description: $this->description,
            quote: $quote,
        );
    }
}
