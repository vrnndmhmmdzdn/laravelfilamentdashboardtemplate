<?php

namespace Modules\TryoutOnline\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use App\Models\User;
use Illuminate\Database\Eloquent\Casts\Attribute;

class TryoutUserTryout extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'tryout_package_id',
        'started_at',
        'finished_at',
        'total_score',
        'status',
    ];

    protected $casts = [
        'started_at' => 'datetime',
        'finished_at' => 'datetime',
        'total_score' => 'decimal:2',
    ];

    /**
     * Get the user that owns the tryout.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the tryout package.
     */
    public function tryoutPackage(): BelongsTo
    {
        return $this->belongsTo(TryoutPackage::class);
    }

    /**
     * Get the user answers for the tryout.
     */
    public function userAnswers(): HasMany
    {
        return $this->hasMany(TryoutUserAnswer::class);
    }

    /**
     * Get the ranking for the tryout.
     */
    public function ranking(): HasOne
    {
        return $this->hasOne(TryoutRanking::class);
    }

    /**
     * Calculate completion time in minutes.
     */
    public function getCompletionTimeMinutesAttribute(): ?int
    {
        if (!$this->finished_at || !$this->started_at) {
            return null;
        }

        return $this->started_at->diffInMinutes($this->finished_at);
    }

    public function durationFormatted(): Attribute
    {
        return Attribute::make(
            get: function () {
                if (!$this->started_at || !$this->finished_at) return '-';

                $seconds = $this->started_at->diffInSeconds($this->finished_at);

                $hours = intdiv($seconds, 3600);
                $seconds = $seconds % 3600;

                $minutes = intdiv($seconds, 60);
                $remain = $seconds % 60;

                if ($hours === 0) {
                    return "{$minutes} menit {$remain} detik";
                }

                return "{$hours} jam {$minutes} menit {$remain} detik";
            }
        );
    }
}