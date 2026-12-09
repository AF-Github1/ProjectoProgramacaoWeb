<?php

namespace App\Commands;

use App\Commands\Contracts\Command;
use App\Commands\Contracts\DescribesAdminAction;
use App\Models\Order;

class ResolveOrderCommand implements Command, DescribesAdminAction
# actualização de aluguer ou pedido de extensão por ação administrativa
{
    public function __construct(
        private Order $order,
        private string $status,
        private ?array $technicianIds = null,
    ) {}

    public function execute(): Order
    {
        $this->order->status = $this->status;

        if ($this->technicianIds !== null) {
            $ids = array_values(array_unique(array_map('intval', $this->technicianIds)));
            $this->order->technicians()->sync($ids);
            $this->order->technician = $ids[0] ?? null;
        }

        if (in_array($this->status, ['completed', 'rejected'], true)) {
            $this->order->claimed_by_admin_id = null;
            $this->order->claimed_at = null;
        }

        $this->order->save();

        return $this->order->fresh(['leadTechnician', 'technicians']);
    }

    public function adminDescription(): string
    # log admin, que inclui os técnicos chamados
    {
        $statusLabel = match ($this->status) {
            'pending' => 'pendente',
            'approved' => 'aprovado',
            'completed' => 'concluído',
            'rejected' => 'rejeitado',
            default => $this->status,
        };

        $techInfo = $this->technicianIds !== null
            ? ' ('.count(array_unique($this->technicianIds)).' técnico(s) atribuído(s))'
            : '';

        return "Atualizou pedido #{$this->order->id} para estado {$statusLabel}{$techInfo}.";
    }
}
