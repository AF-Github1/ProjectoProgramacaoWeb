<?php

namespace App\Commands\Contracts;

interface Command #referir a App\Commands\Contracts\Command
{
    public function execute(): mixed; # semelhante a T type, aceita qualquer valor, para aceitar qualquer return dos vários comandos chamados
}
