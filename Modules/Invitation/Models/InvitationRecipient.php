<?php

namespace Modules\Invitation\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

class InvitationRecipient extends Model
{
    protected $fillable = [
        'invitation_id',
        'name',
        'slug',
        'open_count',
        'opened_at',
        'last_opened_at',
        'last_opened_ip',
    ];

    protected $casts = [
        'opened_at' => 'datetime',
        'last_opened_at' => 'datetime',
    ];

    protected static function booted(): void
    {
        static::creating(function (InvitationRecipient $recipient) {
            $baseSlug = Str::slug($recipient->slug ?: $recipient->name);
            if ($baseSlug === '') {
                $baseSlug = 'tamu';
            }

            $slug = $baseSlug;

            while (static::query()
                ->where('invitation_id', $recipient->invitation_id)
                ->where('slug', $slug)
                ->exists()) {
                $slug = $baseSlug . '-' . Str::lower(Str::random(4));
            }

            $recipient->slug = $slug;
        });
    }

    public function invitation(): BelongsTo
    {
        return $this->belongsTo(Invitation::class);
    }

    public function markAsOpened(?string $ipAddress = null): void
    {
        $now = now();

        $this->open_count++;
        $this->last_opened_at = $now;
        $this->last_opened_ip = $ipAddress;

        if (!$this->opened_at) {
            $this->opened_at = $now;
        }

        $this->save();
    }
}

