<?php

namespace Modules\Pos\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Modules\Pos\Database\Factories\PosTransactionItemFactory;

class PosTransactionItem extends Model
{
    protected $table = 'pos_transaction_items';
    use HasFactory;

    /**
     * Create a new factory instance for the model.
     */
    protected static function newFactory()
    {
        return PosTransactionItemFactory::new();
    }

    protected $fillable = [
        'pos_transaction_id',
        'pos_product_sku_id',
        'pos_product_name',
        'pos_variant_info',
        'pos_quantity',
        'price',
        'subtotal',
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'subtotal' => 'decimal:2',
    ];

    /**
     * Relasi ke transaction
     */
    public function transaction(): BelongsTo
    {
        return $this->belongsTo(PosTransaction::class, 'pos_transaction_id');
    }

    /**
     * Relasi ke product SKU
     */
    public function productSku(): BelongsTo
    {
        return $this->belongsTo(PosProductSku::class);
    }
}