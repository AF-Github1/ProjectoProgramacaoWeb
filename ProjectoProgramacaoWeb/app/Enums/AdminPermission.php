<?php

namespace App\Enums;

enum AdminPermission: string
# enum para permissões de admninistrador de modo a definir permissões
{
    case Full = 'full';
    case Partial = 'partial';
    case ReadOnly = 'read_only';

    public function label(): string
    # Devolução de permissões de determinado admnistrador
    {
        return match ($this) {
            self::Full => 'Acesso total',
            self::Partial => 'Acesso parcial',
            self::ReadOnly => 'Só leitura',
        };
    }
}
