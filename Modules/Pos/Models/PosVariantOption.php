<?php

namespace Modules\Pos\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Modules\Pos\Database\Factories\PosVariantOptionFactory;

class PosVariantOption extends Model
{
    protected $table = 'pos_variant_options';
    use HasFactory;

    /**
     * Create a new factory instance for the model.
     */
    protected static function newFactory()
    {
        return PosVariantOptionFactory::new();
    }

    protected $fillable = [
        'pos_variant_type_id',
        'pos_product_id',
        'name',
        'sort_order',
    ];

    /**
     * Relasi ke variant type
     */
    public function variantType(): BelongsTo
    {
        return $this->belongsTo(PosVariantType::class, 'pos_variant_type_id');
    }

    /**
     * Relasi ke product
     */
    public function product(): BelongsTo
    {
        return $this->belongsTo(PosProduct::class);
    }

    /**
     * Relasi ke product SKUs sebagai variant option 1
     */
    public function productSkusAsOption1(): HasMany
    {
        return $this->hasMany(PosProductSku::class, 'pos_variant_option_1_id');
    }

    /**
     * Relasi ke product SKUs sebagai variant option 2
     */
    public function productSkusAsOption2(): HasMany
    {
        return $this->hasMany(PosProductSku::class, 'pos_variant_option_2_id');
    }
}