<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;
use Illuminate\Foundation\Auth\User as Authenticatable; # contract auth:client/auth:admin/auth:sanctum
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class Client extends Authenticatable
# lida com os clientes, incluindo credenciais e ligando-se a tabelas como orders e worksites a nível de definir 
# quem os possui
{
    use HasApiTokens;
    use HasFactory;
    use Notifiable;

    protected $table = 'client';

    protected $primaryKey = 'id_user';

    public $timestamps = false;

    protected $fillable = [
        'name',
        'email',
        'password',
        'phone',
        'address',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'password' => 'hashed',
    ];

    // Um cliente pode ter vários alugueres
    public function rentals(): HasMany
    {
        return $this->hasMany(RentalRecord::class, 'id_user', 'id_user');
    }

    public function orders(): HasMany
    {
        return $this->hasMany(Order::class, 'user', 'id_user');
    }

    public function worksites(): HasMany
    {
        return $this->hasMany(Location::class, 'id_user', 'id_user');
    }

    public function payments(): HasManyThrough
    {
        return $this->hasManyThrough(
            Payment::class,
            RentalRecord::class,
            'id_user',
            'id_record',
            'id_user',
            'id_record'
        );
    }
}
