<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Equipment extends Model
{
    use HasFactory;

    protected $table = 'equipment';

    protected $primaryKey = 'pin';

    public $incrementing = false;

    protected $keyType = 'int';

    public $timestamps = false;

    protected $fillable = [
        'pin',
        'cat_code',
        'id_location',
        'id_category',
        'acquired_date',
        'description',
    ];

    protected function casts(): array
    {
        return [
            'pin' => 'integer',
            'acquired_date' => 'date',
        ];
    }

    public function specification(): BelongsTo
    {
        return $this->belongsTo(Specification::class, 'cat_code', 'cat_code');
    }

    public function location(): BelongsTo
    {
        return $this->belongsTo(Location::class, 'id_location', 'id_location');
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class, 'id_category', 'id_category');
    }

    public function statusRecords(): HasMany
    {
        return $this->hasMany(StatusRecord::class, 'pin', 'pin');
    }

    public function rentals(): BelongsToMany
    {
        return $this->belongsToMany(RentalRecord::class, 'equipment_order', 'pin', 'id_record');
    }

    protected function name(): Attribute
    {
        return Attribute::make(
            get: function (): string {
                $spec = $this->specification;

                if (! $spec) {
                    return "Equipamento #{$this->pin}";
                }

                return trim("{$spec->name} {$spec->brand}");
            }
        );
    }

    protected function dailyPrice(): Attribute
    {
        return Attribute::make(
            get: fn (): float => (float) ($this->specification?->time_price ?? 0.0),
        );
    }
}
