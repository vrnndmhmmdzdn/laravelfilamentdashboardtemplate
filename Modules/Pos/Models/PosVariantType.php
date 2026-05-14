<?php

namespace Modules\Pos\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Modules\Pos\Database\Factories\PosVariantTypeFactory;

class PosVariantType extends Model
{
    protected $table = 'pos_variant_types';
    use HasFactory;

    /**
     * Create a new factory instance for the model.
     */
    protected static function newFactory()
    {
        return PosVariantTypeFactory::new();
    }

    protected $fillable = [
        'pos_product_id',
        'name',
        'position',
    ];

    /**
     * Relasi ke product
     */
    public function product(): BelongsTo
    {
        return $this->belongsTo(PosProduct::class);
    }

    /**
     * Relasi ke variant options
     */
    public function variantOptions(): HasMany
    {
        return $this->hasMany(PosVariantOption::class)->orderBy('sort_order');
    }
}