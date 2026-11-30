<?php

namespace App\Exceptions;

use DomainException;

class EquipmentUnavailable extends DomainException
{
    /**
     * @param  list<int>  $pins
     */
    public function __construct(
        public readonly array $pins = [],
        string $message = 'Um ou mais equipamentos selecionados não estão disponíveis para o período indicado.'
    ) {
        parent::__construct($message);
    }

    /**
     * @return list<int>
     */
    public function pins(): array
    {
        return $this->pins;
    }
}
