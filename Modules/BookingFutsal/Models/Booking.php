<?php

namespace Modules\BookingFutsal\Models; 

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;
use Modules\BookingFutsal\Database\Factories\BookingFactory;

class Booking extends Model
{
    use HasFactory;

    /**
     * Create a new factory instance for the model.
     */
    protected static function newFactory()
    {
        return BookingFactory::new();
    }

    // Enum untuk lapangan futsal
    const FUTSAL_COURTS = [
        'Lap A' => 'Lap A',
        'Lap B' => 'Lap B',
        'Lap C' => 'Lap C',
        'Lap D' => 'Lap D',
    ];

    protected $fillable = [
        'name',
        'futsal_court',
        'start_at',
        'end_at',
        'price',
        'notes',
        'phone',
    ];

    protected $casts = [
        'start_at' => 'datetime',
        'end_at' => 'datetime',
        'price' => 'decimal:2',
    ];

    /**
     * Scope untuk mendapatkan booking pada tanggal tertentu
     */
    public function scopeOnDate($query, $date)
    {
        return $query->whereDate('start_at', $date);
    }

    /**
     * Scope untuk mendapatkan booking dalam rentang tanggal
     */
    public function scopeBetweenDates($query, $startDate, $endDate)
    {
        return $query->whereBetween('start_at', [$startDate, $endDate]);
    }

    /**
     * Scope untuk mendapatkan booking berdasarkan lapangan
     */
    public function scopeByCourt($query, $court)
    {
        return $query->where('futsal_court', $court);
    }

    /**
     * Accessor untuk mendapatkan durasi booking dalam jam
     */
    public function getDurationAttribute()
    {
        return $this->start_at->diffInHours($this->end_at);
    }

    /**
     * Accessor untuk format waktu yang mudah dibaca
     */
    public function getTimeRangeAttribute()
    {
        return $this->start_at->format('H:i') . ' - ' . $this->end_at->format('H:i');
    }

    /**
     * Accessor untuk mendapatkan total harga berdasarkan durasi
     */
    public function getTotalPriceAttribute()
    {
        return $this->price * $this->duration;
    }

    /**
     * Method untuk mengecek apakah booking bentrok dengan booking lain
     */
    public function isConflictWith($startAt, $endAt, $court)
    {
        return static::where('futsal_court', $court)
            ->where(function ($query) use ($startAt, $endAt) {
                $query->whereBetween('start_at', [$startAt, $endAt])
                    ->orWhereBetween('end_at', [$startAt, $endAt])
                    ->orWhere(function ($q) use ($startAt, $endAt) {
                        $q->where('start_at', '<=', $startAt)
                          ->where('end_at', '>=', $endAt);
                    });
            })
            ->exists();
    }
}