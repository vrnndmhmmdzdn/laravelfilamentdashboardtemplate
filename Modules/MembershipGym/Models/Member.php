<?php

namespace Modules\MembershipGym\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;
use Modules\MembershipGym\Database\Factories\MemberFactory;

class Member extends Model
{
    use HasFactory, SoftDeletes;

    /**
     * Create a new factory instance for the model.
     */
    protected static function newFactory()
    {
        return MemberFactory::new();
    }

    protected $fillable = [
        'name',
        'uuid',
        'package',
        'total_meetings',
        'price',
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'total_meetings' => 'integer',
    ];

    /**
     * Package constants
     */
    const PACKAGE_SILVER = 'silver';
    const PACKAGE_GOLD = 'gold';
    const PACKAGE_PLATINUM = 'platinum';

    /**
     * Package configurations
     */
    public static function getPackageConfig()
    {
        return [
            self::PACKAGE_SILVER => [
                'name' => 'Silver',
                'price' => 500000,
                'meetings' => 20,
            ],
            self::PACKAGE_GOLD => [
                'name' => 'Gold',
                'price' => 1000000,
                'meetings' => 50,
            ],
            self::PACKAGE_PLATINUM => [
                'name' => 'Platinum',
                'price' => 1500000,
                'meetings' => 150,
            ],
        ];
    }

    /**
     * Get package details
     */
    public function getPackageDetailsAttribute()
    {
        $config = self::getPackageConfig();
        return $config[$this->package] ?? null;
    }

    /**
     * Get package name
     */
    public function getPackageNameAttribute()
    {
        return $this->package_details['name'] ?? '';
    }

    /**
     * Boot method untuk generate UUID otomatis
     */
    protected static function boot()
    {
        parent::boot();
        
        static::creating(function ($member) {
            if (empty($member->uuid)) {
                $member->uuid = Str::uuid();
            }
        });
    }

    /**
     * Relasi dengan member attendances
     */
    public function attendances()
    {
        return $this->hasMany(MemberAttendance::class);
    }

    /**
     * Scope untuk mencari member berdasarkan UUID
     */
    public function scopeByUuid($query, $uuid)
    {
        return $query->where('uuid', $uuid);
    }

    /**
     * Scope untuk member aktif (tidak dihapus)
     */
    public function scopeActive($query)
    {
        return $query->whereNull('deleted_at');
    }

    /**
     * Method untuk menambah kehadiran
     */
    public function addAttendance($attendedAt = null)
    {
        $attendance = $this->attendances()->create([
            'attended_at' => $attendedAt ?? now(),
        ]);

        // Update total meetings
        $this->increment('total_meetings');

        return $attendance;
    }

    /**
     * Method untuk mendapatkan kehadiran bulan ini
     */
    public function getMonthlyAttendances($month = null, $year = null)
    {
        $month = $month ?? now()->month;
        $year = $year ?? now()->year;

        return $this->attendances()
            ->whereMonth('attended_at', $month)
            ->whereYear('attended_at', $year)
            ->orderBy('attended_at', 'desc')
            ->get();
    }

    /**
     * Method untuk mendapatkan total kehadiran bulan ini
     */
    public function getMonthlyAttendanceCount($month = null, $year = null)
    {
        return $this->getMonthlyAttendances($month, $year)->count();
    }

    /**
     * Method untuk mendapatkan total kehadiran yang sudah dilakukan
     */
    public function getTotalAttendedMeetings()
    {
        return $this->attendances()->count();
    }

    /**
     * Method untuk mendapatkan sisa meeting yang belum dihadiri
     */
    public function getRemainingMeetings()
    {
        $attended = $this->getTotalAttendedMeetings();
        $remaining = $this->total_meetings - $attended;
        return max(0, $remaining); // Pastikan tidak negatif
    }

    /**
     * Method untuk mendapatkan persentase kehadiran
     */
    public function getAttendancePercentage()
    {
        if ($this->total_meetings == 0) {
            return 0;
        }
        
        $attended = $this->getTotalAttendedMeetings();
        $percentage = ($attended / $this->total_meetings) * 100;
        return round($percentage, 1);
    }
}