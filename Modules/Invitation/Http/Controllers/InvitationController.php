<?php

namespace Modules\Invitation\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Modules\Invitation\Models\Invitation;
use Modules\Invitation\Models\InvitationGuest;

class InvitationController extends Controller
{
    public function show($slug, $recipientSlug = null)
    {
        return view('invitation::show', [
            'slug' => $slug,
            'recipientSlug' => $recipientSlug,
        ]);
    }

    public function rsvp(Request $request, $slug)
    {
        $invitation = Invitation::where('slug', $slug)
            ->where('is_active', true)
            ->firstOrFail();

        if (!$invitation->isRsvpOpen()) {
            return back()->with('error', 'RSVP sudah ditutup untuk undangan ini.');
        }

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'nullable|email|max:255',
            'phone' => 'nullable|string|max:20',
            'number_of_guests' => 'required|integer|min:1|max:10',
            'rsvp_status' => 'required|in:attending,not_attending,maybe',
            'message' => 'nullable|string|max:500',
        ]);

        $guest = InvitationGuest::create([
            'invitation_id' => $invitation->id,
            'name' => $validated['name'],
            'email' => $validated['email'] ?? null,
            'phone' => $validated['phone'] ?? null,
            'number_of_guests' => $validated['number_of_guests'],
            'rsvp_status' => $validated['rsvp_status'],
            'message' => $validated['message'] ?? null,
            'is_published' => true,
            'rsvp_at' => now(),
            'ip_address' => $request->ip(),
        ]);

        if ($validated['rsvp_status'] === 'attending') {
            $invitation->increment('rsvp_count');
        }

        return back()->with('success', 'Terima kasih! Konfirmasi kehadiran Anda telah kami terima.');
    }
}
