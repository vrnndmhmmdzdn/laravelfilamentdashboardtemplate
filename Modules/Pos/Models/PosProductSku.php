<?php

namespace Modules\Pos\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Modules\Pos\Database\Factories\PosProductSkuFactory;

class PosProductSku extends Model
{
    protected $table = 'pos_product_skus';
    use HasFactory;

    /**
     * Create a new factory instance for the model.
     */
    protected static function newFactory()
    {
        return PosProductSkuFactory::new();
    }

    protected $fillable = [
        'pos_product_id',
        'sku',
        'pos_variant_option_1_id',
        'pos_variant_option_2_id',
        'price',
        'stock',
        'is_active',
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'is_active' => 'boolean',
    ];

    /**
     * Relasi ke product
     */
    public function product(): BelongsTo
    {
        return $this->belongsTo(PosProduct::class, 'pos_product_id');
    }

    /**
     * Relasi ke variant option 1
     */
    public function variantOption1(): BelongsTo
    {
        return $this->belongsTo(PosVariantOption::class, 'pos_variant_option_1_id');
    }

    /**
     * Relasi ke variant option 2
     */
    public function variantOption2(): BelongsTo
    {
        return $this->belongsTo(PosVariantOption::class, 'pos_variant_option_2_id');
    }

    /**
     * Relasi ke transaction items
     */
    public function transactionItems(): HasMany
    {
        return $this->hasMany(PosTransactionItem::class);
    }

    /**
     * Get variant info string
     */
    public function getVariantInfoAttribute(): string
    {
        $variants = [];
        
        if ($this->variantOption1) {
            $variants[] = $this->variantOption1->variantType->name . ': ' . $this->variantOption1->name;
        }
        
        if ($this->variantOption2) {
            $variants[] = $this->variantOption2->variantType->name . ': ' . $this->variantOption2->name;
        }
        
        return implode(', ', $variants);
    }
}