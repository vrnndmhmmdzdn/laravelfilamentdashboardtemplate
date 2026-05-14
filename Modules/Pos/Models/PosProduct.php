<?php

namespace Modules\Pos\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Modules\Pos\Database\Factories\PosProductFactory;

class PosProduct extends Model
{
    protected $table = 'pos_products';

    use HasFactory;

    /**
     * Create a new factory instance for the model.
     */
    protected static function newFactory()
    {
        return PosProductFactory::new();
    }

    protected $fillable = [
        'name',
        'category',
        'description',
        'has_variants',
    ];

    protected $casts = [
        'has_variants' => 'boolean',
    ];

    /**
     * Relasi ke variant types
     */
    public function variantTypes(): HasMany
    {
        return $this->hasMany(PosVariantType::class);
    }

    /**
     * Relasi ke variant options
     */
    public function variantOptions(): HasMany
    {
        return $this->hasMany(PosVariantOption::class);
    }

    /**
     * Relasi ke product SKUs
     */
    public function productSkus(): HasMany
    {
        return $this->hasMany(PosProductSku::class);
    }

    /**
     * Get active SKUs
     */
    public function activeSkus(): HasMany
    {
        return $this->hasMany(PosProductSku::class)->where('is_active', true);
    }
}