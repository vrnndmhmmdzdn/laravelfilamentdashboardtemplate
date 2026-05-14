<?php

namespace Modules\GuruLes\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Modules\GuruLes\Database\Factories\GuruLesFactory;

class GuruLes extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'guru_les';

    protected $fillable = [
        'name',
        'whatsapp',
        'subject',
        'latitude',
        'longitude',
    ];

    protected $casts = [
        'latitude' => 'decimal:8',
        'longitude' => 'decimal:8',
    ];

    // Accessor untuk WhatsApp link
    public function getWhatsappLinkAttribute()
    {
        $phone = preg_replace('/[^0-9]/', '', $this->whatsapp);
        if (substr($phone, 0, 1) === '0') {
            $phone = '62' . substr($phone, 1);
        }
        return 'https://wa.me/' . $phone;
    }

    // Accessor untuk format nama dengan mata pelajaran
    public function getFullNameAttribute()
    {
        return $this->name . ' - ' . $this->subject;
    }

    /**
     * Create a new factory instance for the model.
     */
    protected static function newFactory()
    {
        return GuruLesFactory::new();
    }
}