<?php

namespace Modules\Invitation\Livewire;

use Livewire\Component;
use Modules\Invitation\Models\Invitation;
use Modules\Invitation\Models\InvitationRecipient;

class ShowInvitation extends Component
{
    public Invitation $invitation;
    public ?InvitationRecipient $recipient = null;
    public ?string $recipientName = null;
    public $publicGuestMessages = [];
    public $showMusic = false;
    public $isOpen = false;
    public $rsvpSubmitted = false;

    // Form properties
    public $name = '';
    public $phone = '';
    public $rsvp_status = '';
    public $number_of_guests = 1;
    public $message = '';

    public function mount($slug, $recipientSlug = null)
    {
        $this->invitation = Invitation::where('slug', $slug)
            ->where('is_active', true)
            ->with([
                'galleries' => function ($query) {
                    $query->where('is_active', true)
                        ->orderBy('sort_order');
                }
            ])
            ->firstOrFail();

        // Increment view count
        $this->invitation->increment('view_count');

        if ($recipientSlug) {
            $this->recipient = $this->invitation->recipients()
                ->where('slug', $recipientSlug)
                ->first();

            abort_unless($this->recipient, 404);

            $this->recipientName = $this->recipient->name;
            $this->recipient->markAsOpened(request()->ip());
        }

        $this->publicGuestMessages = $this->invitation->guests()
            ->where('is_published', true)
            ->latest('rsvp_at')
            ->limit(12)
            ->get();
    }

    public function getEmbedMapUrl()
    {
        if (!$this->invitation->venue_map_url) {
            return null;
        }

        $url = $this->invitation->venue_map_url;

        // If already an embed URL, return as is
        if (str_contains($url, '/embed')) {
            return $url;
        }

        // Extract coordinates or place ID from various Google Maps URL formats
        // Format 1: https://maps.app.goo.gl/xxxxx (short link)
        if (str_contains($url, 'maps.app.goo.gl') || str_contains($url, 'goo.gl')) {
            // For short links, just use the full URL in embed
            return 'https://www.google.com/maps?q=' . urlencode($url) . '&output=embed';
        }

        // Format 2: https://www.google.com/maps/place/.../@lat,lng
        if (preg_match('/@(-?\d+\.\d+),(-?\d+\.\d+)/', $url, $matches)) {
            return 'https://www.google.com/maps?q=' . $matches[1] . ',' . $matches[2] . '&output=embed';
        }

        // Format 3: https://www.google.com/maps/search/place+name
        if (str_contains($url, '/maps/search/')) {
            preg_match('/\/maps\/search\/([^\/\?]+)/', $url, $matches);
            if (isset($matches[1])) {
                return 'https://www.google.com/maps?q=' . $matches[1] . '&output=embed';
            }
        }

        // Format 4: Any other Google Maps URL - try to use as query
        return 'https://www.google.com/maps?q=' . urlencode($url) . '&output=embed';
    }

    public function toggleMusic()
    {
        $this->showMusic = !$this->showMusic;
    }

    public function submitRsvp()
    {
        $validated = $this->validate([
            'name' => 'required|string|max:255',
            'phone' => 'nullable|string|max:20',
            'rsvp_status' => 'required|in:attending,not_attending,maybe,pending',
            'number_of_guests' => 'required|integer|min:1|max:10',
            'message' => 'nullable|string|max:500',
        ]);

        $this->invitation->guests()->create(array_merge($validated, [
            'rsvp_at' => now(),
            'ip_address' => request()->ip(),
            'is_published' => true,
        ]));

        $this->rsvpSubmitted = true;

        $this->publicGuestMessages = $this->invitation->guests()
            ->where('is_published', true)
            ->latest('rsvp_at')
            ->limit(12)
            ->get();

        $this->reset(['name', 'phone', 'rsvp_status', 'number_of_guests', 'message']);
    }

    public function render()
    {
        $theme = $this->invitation->theme ?? 'tema-1';
        $viewMap = [
            'tema-1' => 'invitation::livewire.themes.tema-1',
            'tema-2' => 'invitation::livewire.themes.tema-2',
            'tema-3' => 'invitation::livewire.themes.tema-3',
            'tema-4' => 'invitation::livewire.themes.tema-4',
            'tema-5' => 'invitation::livewire.themes.tema-5',
        ];

        $view = $viewMap[$theme] ?? $viewMap['tema-1'];

        return view($view);
    }
}
