<?php

namespace Modules\CariKos\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Modules\CariKos\Database\Factories\KosanFactory;

class Kosan extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'kosans';

    /**
     * Create a new factory instance for the model.
     */
    protected static function newFactory()
    {
        return KosanFactory::new();
    }

    protected $fillable = [
        'nama',
        'kota',
        'alamat',
        'latitude',
        'longitude',
        'harga',
        'jumlah_kamar',
        'whatsapp',
    ];

    protected $casts = [
        'latitude' => 'decimal:8',
        'longitude' => 'decimal:8',
        'harga' => 'integer',
        'jumlah_kamar' => 'integer',
    ];

    protected $appends = [
        'formatted_harga',
        'whatsapp_link',
    ];

    // Accessor untuk format harga
    public function getFormattedHargaAttribute()
    {
        return 'Rp ' . number_format($this->harga, 0, ',', '.');
    }

    // Accessor untuk WhatsApp link
    public function getWhatsappLinkAttribute()
    {
        $phone = preg_replace('/[^0-9]/', '', $this->whatsapp);
        if (substr($phone, 0, 1) === '0') {
            $phone = '62' . substr($phone, 1);
        }
        return 'https://wa.me/' . $phone;
    }
}