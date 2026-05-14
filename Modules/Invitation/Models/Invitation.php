<?php

namespace Modules\Invitation\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class Invitation extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'slug',
        'title',
        'groom_name',
        'groom_photo',
        'bride_name',
        'bride_photo',
        'description',
        'cover_image',
        'theme',
        // Wedding (Akad) Details
        'wedding_date',
        'wedding_time',
        'wedding_end_time',
        'wedding_venue_name',
        'wedding_venue_address',
        // Reception Details
        'reception_date',
        'reception_time',
        'reception_end_time',
        'venue_name',
        'venue_address',
        'venue_map_url',
        'venue_latitude',
        'venue_longitude',
        'dress_code',
        'additional_info',
        'background_music',
        'is_active',
        'enable_rsvp',
        'show_rsvp_public',
        'enable_gallery',
        'enable_music',
        'rsvp_deadline',
        'view_count',
        'rsvp_count',
    ];

    protected $casts = [
        'wedding_date' => 'datetime',
        'wedding_time' => 'datetime',
        'wedding_end_time' => 'datetime',
        'reception_date' => 'datetime',
        'reception_time' => 'datetime',
        'reception_end_time' => 'datetime',
        'rsvp_deadline' => 'datetime',
        'is_active' => 'boolean',
        'enable_rsvp' => 'boolean',
        'show_rsvp_public' => 'boolean',
        'enable_gallery' => 'boolean',
        'enable_music' => 'boolean',
        'venue_latitude' => 'decimal:8',
        'venue_longitude' => 'decimal:8',
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($invitation) {
            if (empty($invitation->slug)) {
                $invitation->slug = Str::slug($invitation->title . '-' . Str::random(6));
            }
        });
    }

    /**
     * Get all guests for this invitation
     */
    public function guests(): HasMany
    {
        return $this->hasMany(InvitationGuest::class);
    }

    /**
     * Get all recipients for this invitation
     */
    public function recipients(): HasMany
    {
        return $this->hasMany(InvitationRecipient::class);
    }

    /**
     * Get all gallery images for this invitation
     */
    public function galleries(): HasMany
    {
        return $this->hasMany(InvitationGallery::class)->orderBy('sort_order');
    }

    /**
     * Get attending guests
     */
    public function attendingGuests(): HasMany
    {
        return $this->guests()->where('rsvp_status', 'attending');
    }

    /**
     * Get not attending guests
     */
    public function notAttendingGuests(): HasMany
    {
        return $this->guests()->where('rsvp_status', 'not_attending');
    }

    /**
     * Get pending guests
     */
    public function pendingGuests(): HasMany
    {
        return $this->guests()->where('rsvp_status', 'pending');
    }

    /**
     * Increment view count
     */
    public function incrementViewCount(): void
    {
        $this->increment('view_count');
    }

    /**
     * Get event type label
     */
    public function getEventTypeLabel(): string
    {
        return config('invitation.event_types')[$this->event_type] ?? $this->event_type;
    }

    /**
     * Get theme label
     */
    public function getThemeLabel(): string
    {
        return config('invitation.themes')[$this->theme] ?? $this->theme;
    }

    /**
     * Check if RSVP is still open
     */
    public function isRsvpOpen(): bool
    {
        if (!$this->enable_rsvp) {
            return false;
        }

        if ($this->rsvp_deadline) {
            return now()->lessThanOrEqualTo($this->rsvp_deadline);
        }

        return true;
    }

    /**
     * Get total confirmed guests
     */
    public function getTotalConfirmedGuests(): int
    {
        return $this->attendingGuests()->sum('number_of_guests');
    }
}
