<?php

namespace Modules\Xendit\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\HasMany;

class XenditCredential extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'name',
        'environment',
        'api_key',
        'public_key',
        'webhook_token',
        'callback_url',
        'success_redirect_url',
        'failure_redirect_url',
        'is_active',
        'notes',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    protected $hidden = [
        'api_key',
        'public_key',
        'webhook_token',
    ];

    /**
     * Boot method untuk handle enkripsi dan aktif credential
     */
    protected static function boot()
    {
        parent::boot();

        // Ketika credential diaktifkan, nonaktifkan yang lain di environment yang sama
        static::saving(function ($credential) {
            if ($credential->is_active) {
                static::where('environment', $credential->environment)
                    ->where('id', '!=', $credential->id)
                    ->update(['is_active' => false]);
            }
        });
    }

    /**
     * Accessor untuk dekripsi api key
     */
    public function getApiKeyAttribute($value)
    {
        if (!$value) {
            return null;
        }
        
        try {
            return decrypt($value);
        } catch (\Illuminate\Contracts\Encryption\DecryptException $e) {
            \Log::warning('Failed to decrypt api_key for XenditCredential ID: ' . $this->id . '. The APP_KEY may have changed.');
            return null;
        }
    }

    /**
     * Mutator untuk enkripsi api key
     */
    public function setApiKeyAttribute($value)
    {
        $this->attributes['api_key'] = $value ? encrypt($value) : null;
    }

    /**
     * Accessor untuk dekripsi public key
     */
    public function getPublicKeyAttribute($value)
    {
        if (!$value) {
            return null;
        }
        
        try {
            return decrypt($value);
        } catch (\Illuminate\Contracts\Encryption\DecryptException $e) {
            \Log::warning('Failed to decrypt public_key for XenditCredential ID: ' . $this->id . '. The APP_KEY may have changed.');
            return null;
        }
    }

    /**
     * Mutator untuk enkripsi public key
     */
    public function setPublicKeyAttribute($value)
    {
        $this->attributes['public_key'] = $value ? encrypt($value) : null;
    }

    /**
     * Accessor untuk dekripsi webhook token
     */
    public function getWebhookTokenAttribute($value)
    {
        if (!$value) {
            return null;
        }
        
        try {
            return decrypt($value);
        } catch (\Illuminate\Contracts\Encryption\DecryptException $e) {
            \Log::warning('Failed to decrypt webhook_token for XenditCredential ID: ' . $this->id . '. The APP_KEY may have changed.');
            return null;
        }
    }

    /**
     * Mutator untuk enkripsi webhook token
     */
    public function setWebhookTokenAttribute($value)
    {
        $this->attributes['webhook_token'] = $value ? encrypt($value) : null;
    }

    /**
     * Relasi ke transactions
     */
    public function transactions(): HasMany
    {
        return $this->hasMany(XenditTransaction::class);
    }

    /**
     * Scope untuk credential aktif
     */
    public function scopeActive($query, $environment = null)
    {
        $query->where('is_active', true);

        if ($environment) {
            $query->where('environment', $environment);
        }

        return $query;
    }

    /**
     * Get credential aktif berdasarkan environment
     */
    public static function getActiveCredential($environment = 'sandbox')
    {
        return static::active($environment)->first();
    }
}
