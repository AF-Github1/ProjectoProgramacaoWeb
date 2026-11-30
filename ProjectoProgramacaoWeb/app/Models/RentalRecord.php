<?php

namespace App\Models;

use App\Enums\RentalStatus;
use App\States\Rental\RentalState;
use App\States\Rental\RentalStateFactory;
use Carbon\Carbon;
use Carbon\CarbonInterface;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class RentalRecord extends Model
{
    use HasFactory;

    protected $table = 'rental_record';

    protected $primaryKey = 'id_record';

    public $timestamps = true;

    protected $fillable = [
        'id_user',
        'id_location',
        'order_status',
        'rental_date',
        'return_date',
        'max_return_date',
        'price',
        'description',
    ];

    protected function casts(): array
    {
        return [
            'order_status' => RentalStatus::class,
            'rental_date' => 'date',
            'return_date' => 'date',
            'max_return_date' => 'date',
            'price' => 'decimal:2',
        ];
    }

    public function client(): BelongsTo
    {
        return $this->belongsTo(Client::class, 'id_user', 'id_user');
    }

    public function equipment(): BelongsToMany
    {
        return $this->belongsToMany(Equipment::class, 'equipment_order', 'id_record', 'pin');
    }

    public function destination(): BelongsTo
    {
        return $this->belongsTo(Location::class, 'id_location', 'id_location');
    }

    public function orders(): HasMany
    {
        return $this->hasMany(Order::class, 'id_record', 'id_record');
    }

    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class, 'id_record', 'id_record');
    }

    public function scopeBlocking(Builder $query): Builder
    {
        return $query->whereIn('order_status', RentalStatus::blockingValues());
    }

    public function scopeOverlapping(Builder $query, CarbonInterface|string $from, CarbonInterface|string $to): Builder
    {
        $fromDate = Carbon::parse($from)->toDateString();
        $toDate = Carbon::parse($to)->toDateString();

        return $query
            ->whereDate('rental_date', '<=', $toDate)
            ->whereDate('max_return_date', '>=', $fromDate);
    }

    public function days(): int
    {
        return (int) $this->rental_date->copy()->startOfDay()->diffInDays($this->max_return_date->copy()->startOfDay()) + 1;
    }

    public function state(): RentalState
    {
        return RentalStateFactory::for($this);
    }

    public function isOverdue(): bool
    {
        return $this->order_status === RentalStatus::Active
            && $this->max_return_date->copy()->startOfDay()->lessThan(now()->startOfDay());
    }
}
