<?php

namespace Modules\TryoutOnline\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class TryoutPackage extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'description',
        'duration_minutes',
        'passing_grade',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    /**
     * Get the questions for the tryout package.
     */
    public function questions(): HasMany
    {
        return $this->hasMany(TryoutQuestion::class)->orderBy('order_number');
    }

    /**
     * Get the user tryouts for the package.
     */
    public function userTryouts(): HasMany
    {
        return $this->hasMany(TryoutUserTryout::class);
    }

    /**
     * Get the rankings for the package.
     */
    public function rankings(): HasMany
    {
        return $this->hasMany(TryoutRanking::class)->orderBy('rank');
    }
}