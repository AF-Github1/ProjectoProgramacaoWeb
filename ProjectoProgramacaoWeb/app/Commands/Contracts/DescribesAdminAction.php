<?php

namespace App\Commands\Contracts;

interface DescribesAdminAction # devolução de descrição a descrever ação tomada, a efeitos de registo
{
    public function adminDescription(): string; 
}
