<?php

namespace Modules\Xendit\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class XenditTransaction extends Model
{
    protected $fillable = [
        'xendit_credential_id',
        'external_id',
        'invoice_id',
        'invoice_url',
        'amount',
        'payment_method',
        'payment_channel',
        'status',
        'paid_at',
        'customer_details',
        'item_details',
        'metadata',
        'raw_response',
        'updated_via',
        'status_updated_at',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'paid_at' => 'datetime',
        'customer_details' => 'array',
        'item_details' => 'array',
        'metadata' => 'array',
    ];

    /**
     * Relasi ke credential
     */
    public function credential(): BelongsTo
    {
        return $this->belongsTo(XenditCredential::class, 'xendit_credential_id');
    }

    /**
     * Scope untuk filter berdasarkan status
     */
    public function scopeByStatus($query, $status)
    {
        return $query->where('status', $status);
    }

    /**
     * Scope untuk transaksi sukses
     */
    public function scopeSuccess($query)
    {
        return $query->whereIn('status', ['PAID', 'SETTLED']);
    }

    /**
     * Scope untuk transaksi pending
     */
    public function scopePending($query)
    {
        return $query->where('status', 'PENDING');
    }

    /**
     * Scope untuk transaksi gagal
     */
    public function scopeFailed($query)
    {
        return $query->whereIn('status', ['EXPIRED', 'FAILED']);
    }

    /**
     * Check apakah transaksi sukses
     */
    public function isSuccess(): bool
    {
        return in_array($this->status, ['PAID', 'SETTLED']);
    }

    /**
     * Check apakah transaksi pending
     */
    public function isPending(): bool
    {
        return $this->status === 'PENDING';
    }

    /**
     * Check apakah transaksi gagal
     */
    public function isFailed(): bool
    {
        return in_array($this->status, ['EXPIRED', 'FAILED']);
    }
}
