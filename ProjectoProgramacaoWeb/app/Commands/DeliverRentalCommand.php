<?php

namespace App\Commands;

use App\Commands\Contracts\Command;
use App\Commands\Contracts\DescribesAdminAction;
use App\Models\RentalRecord;

class DeliverRentalCommand implements Command, DescribesAdminAction

# Encapsulação de pedidos para registo de entrega ou ativação de aluguer
{
    public function __construct( 
    
        private RentalRecord $rental,
    ) {}

    public function execute(): RentalRecord
    # chama instância de estado existente, actualiza com estado novo
    {
        $this->rental->state()->deliver();

        return $this->rental->fresh();
    }

    public function adminDescription(): string
    # admin log
    {
        return "Registou a entrega do aluguer #{$this->rental->id_record}.";
    }
}
