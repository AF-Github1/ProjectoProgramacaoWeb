<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Order extends Model
{
    use HasFactory;

    protected $table = 'order';

    protected $primaryKey = 'id';

    public $timestamps = true;

    protected $fillable = [
        'user',
        'technician',
        'price',
        'id_record',
        'type',
        'support_type',
        'status',
        'description',
        'requested_return_date',
        'technicians_requested',
    ];

    protected function casts(): array
    {
        return [
            'price' => 'decimal:2',
            'requested_return_date' => 'date',
            'technicians_requested' => 'integer',
        ];
    }

    public function client(): BelongsTo
    {
        return $this->belongsTo(Client::class, 'user', 'id_user');
    }

    public function leadTechnician(): BelongsTo
    {
        return $this->belongsTo(Technician::class, 'technician', 'id_technician');
    }

    public function technicians(): BelongsToMany
    {
        return $this->belongsToMany(Technician::class, 'order_technician', 'id_order', 'id_technician');
    }

    public function rental(): BelongsTo
    {
        return $this->belongsTo(RentalRecord::class, 'id_record', 'id_record');
    }

    public function scopeSupport(Builder $query): Builder
    {
        return $query->where('type', 'support');
    }

    public function scopeExtension(Builder $query): Builder
    {
        return $query->where('type', 'extension');
    }
}
