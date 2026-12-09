<?php

namespace App\Commands;

use App\Commands\Contracts\Command;
use App\Commands\Contracts\DescribesAdminAction;
use App\Models\Client;

class UpdateClientProfileCommand implements Command, DescribesAdminAction
# Actualização de perfil de cliente por ação administrativa
{
    private const ALLOWED_FIELDS = [
        'name',
        'email',
        'phone',
        'address',
        'password',
    ];

    private array $updatedFields = [];

    public function __construct(
        private Client $client,
        private array $changes,
    ) {}

    public function execute(): Client
    {
        $filtered = array_intersect_key($this->changes, array_flip(self::ALLOWED_FIELDS));

        if (array_key_exists('password', $filtered) && ($filtered['password'] === null || $filtered['password'] === '')) {
            unset($filtered['password']);
        }

        $this->updatedFields = array_keys($filtered);

        $this->client->fill($filtered);
        $this->client->save();

        return $this->client->fresh();
    }

    public function adminDescription(): string
    # log admin, 
    {
        $labels = [
            'name' => 'nome',
            'email' => 'e-mail',
            'phone' => 'telefone',
            'address' => 'morada',
            'password' => 'palavra-passe',
        ];

        $translated = array_map(
            fn (string $field): string => $labels[$field] ?? $field,
            $this->updatedFields
        );

        $fields = $translated !== [] ? implode(', ', $translated) : 'nenhum';

        return "Editou perfil do cliente #{$this->client->id_user} ({$this->client->name}): {$fields}.";
    }
}
