<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Specification extends Model
# Atributos para com specification, de modo a descrever as características do equipamento, incluindo o preço associado
{
    use HasFactory;

    protected $table = 'specification';

    protected $primaryKey = 'cat_code';

    public $incrementing = false;

    protected $keyType = 'int';

    public $timestamps = false;

    protected $fillable = [
        'cat_code',
        'name',
        'weight',
        'consumption_type',
        'description',
        'brand',
        'dimension',
        'time_price',
    ];

    protected $casts = [
        'cat_code' => 'integer',
        'weight' => 'decimal:2',
        'time_price' => 'decimal:2',
    ];

    public function equipment(): HasMany
    {
        return $this->hasMany(Equipment::class, 'cat_code', 'cat_code');
    }
}
