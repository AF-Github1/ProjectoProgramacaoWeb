<?php

namespace App\Services;

use App\Models\Admin;
use App\Models\AdminActionHistory;
use Illuminate\Support\Str;

class AdminActionLogger
{
    public function log(Admin $admin, string $description): AdminActionHistory
    {
        return AdminActionHistory::create([
            # Criação de log admin, identificando o id de utilizador, descrição de acontecimento e data
            'id_admin' => $admin->id_admin,
            'description' => Str::limit($description, 4000, '...'),
            'action_date' => now(),
        ]);
    }
}
