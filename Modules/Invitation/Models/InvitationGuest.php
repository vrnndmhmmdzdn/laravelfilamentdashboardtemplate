<?php

namespace Modules\Invitation\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class InvitationGuest extends Model
{
    protected $fillable = [
        'invitation_id',
        'name',
        'phone',
        'number_of_guests',
        'rsvp_status',
        'message',
        'is_published',
        'rsvp_at',
        'ip_address',
    ];

    protected $casts = [
        'rsvp_at' => 'datetime',
        'is_published' => 'boolean',
    ];

    /**
     * Get the invitation this guest belongs to
     */
    public function invitation(): BelongsTo
    {
        return $this->belongsTo(Invitation::class);
    }

    /**
     * Get RSVP status label
     */
    public function getRsvpStatusLabel(): string
    {
        return config('invitation.rsvp_status')[$this->rsvp_status] ?? $this->rsvp_status;
    }

    /**
     * Confirm attendance
     */
    public function confirmAttendance(int $numberOfGuests = 1, ?string $message = null): void
    {
        $this->update([
            'rsvp_status' => 'attending',
            'number_of_guests' => $numberOfGuests,
            'message' => $message,
            'rsvp_at' => now(),
        ]);

        $this->invitation->increment('rsvp_count');
    }

    /**
     * Decline attendance
     */
    public function declineAttendance(?string $message = null): void
    {
        $this->update([
            'rsvp_status' => 'not_attending',
            'number_of_guests' => 0,
            'message' => $message,
            'rsvp_at' => now(),
        ]);
    }
}
