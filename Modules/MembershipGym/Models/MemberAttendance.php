<?php

namespace Modules\MembershipGym\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;
use Modules\MembershipGym\Database\Factories\MemberAttendanceFactory;

class MemberAttendance extends Model
{
    use HasFactory;

    /**
     * Create a new factory instance for the model.
     */
    protected static function newFactory()
    {
        return MemberAttendanceFactory::new();
    }

    protected $fillable = [
        'member_id',
        'attended_at',
    ];

    protected $casts = [
        'attended_at' => 'datetime',
    ];

    /**
     * Boot method untuk menambahkan event listeners
     */
    protected static function boot()
    {
        parent::boot();

        // Validasi sebelum membuat attendance baru
        static::creating(function ($attendance) {
            $member = Member::find($attendance->member_id);
            
            if ($member) {
                $currentAttendanceCount = MemberAttendance::where('member_id', $attendance->member_id)->count();
                
                if ($currentAttendanceCount >= $member->total_meetings) {
                    throw new \Exception("Member {$member->name} telah mencapai batas maksimal kehadiran ({$member->total_meetings} pertemuan)");
                }
            }
        });
    }

    /**
     * Relasi dengan member
     */
    public function member()
    {
        return $this->belongsTo(Member::class);
    }

    /**
     * Scope untuk kehadiran pada tanggal tertentu
     */
    public function scopeOnDate($query, $date)
    {
        return $query->whereDate('attended_at', $date);
    }

    /**
     * Scope untuk kehadiran dalam rentang tanggal
     */
    public function scopeBetweenDates($query, $startDate, $endDate)
    {
        return $query->whereBetween('attended_at', [$startDate, $endDate]);
    }

    /**
     * Scope untuk kehadiran bulan ini
     */
    public function scopeThisMonth($query)
    {
        return $query->whereMonth('attended_at', now()->month)
                    ->whereYear('attended_at', now()->year);
    }

    /**
     * Scope untuk kehadiran hari ini
     */
    public function scopeToday($query)
    {
        return $query->whereDate('attended_at', today());
    }

    /**
     * Accessor untuk format tanggal yang mudah dibaca
     */
    public function getFormattedAttendedAtAttribute()
    {
        return $this->attended_at->format('d M Y H:i');
    }
}