<?php

namespace Modules\BookingFutsal\Filament\Pages;

use Livewire\Component;
use Modules\BookingFutsal\Models\Booking;
use Carbon\Carbon;
use Filament\Notifications\Notification;

class BookingForm extends Component
{
    // Step 1: Pilih Tanggal
    public $booking_date;
    
    // Step 2: Pilih Durasi
    public $duration;
    
    // Step 3: Pilih Slot & Lapangan
    public $selected_court;
    public $selected_time_slot;
    
    // Data Customer
    public $name;
    public $phone;
    public $notes;
    public $price = 200000;
    
    // Available slots
    public $available_slots = [];
    
    // Jam operasional
    const OPENING_HOUR = 6;
    const CLOSING_HOUR = 23;
    
    protected $rules = [
        'booking_date' => 'required|date|after_or_equal:today',
        'duration' => 'required|integer|min:1|max:5',
        'selected_court' => 'required|string',
        'selected_time_slot' => 'required',
        'name' => 'required|string|max:255',
        'phone' => 'required|string|max:20',
        'price' => 'required|numeric|min:0',
    ];

    public function mount()
    {
        $this->booking_date = Carbon::today()->format('Y-m-d');
        $this->checkAvailableSlots();
    }

    public function updatedBookingDate()
    {
        $this->reset(['duration', 'selected_court', 'selected_time_slot']);
        $this->available_slots = [];
    }

    public function updatedDuration()
    {
        $this->reset(['selected_court', 'selected_time_slot']);
        $this->checkAvailableSlots();
    }

    public function checkAvailableSlots()
    {
        if (!$this->booking_date || !$this->duration) {
            $this->available_slots = [];
            return;
        }

        $date = Carbon::parse($this->booking_date);
        $duration = (int) $this->duration;
        $now = Carbon::now();
        $isToday = $date->isToday();
        
        // Generate all possible time slots
        $allSlots = [];
        for ($hour = self::OPENING_HOUR; $hour <= self::CLOSING_HOUR - $duration; $hour++) {
            $startTime = sprintf('%02d:00', $hour);
            $endTime = sprintf('%02d:00', $hour + $duration);
            
            // Jika booking hari ini, skip waktu yang sudah lewat
            if ($isToday) {
                $slotStartDateTime = Carbon::parse($this->booking_date . ' ' . $startTime);
                
                // Tambahkan buffer 30 menit dari waktu sekarang
                // Jadi customer harus booking minimal 30 menit dari sekarang
                if ($slotStartDateTime->lte($now->copy()->addMinutes(30))) {
                    continue;
                }
            }
            
            $allSlots[] = [
                'start' => $startTime,
                'end' => $endTime,
                'label' => "{$startTime} - {$endTime}"
            ];
        }

        // Check availability for each court and time slot
        $this->available_slots = [];
        
        foreach (Booking::FUTSAL_COURTS as $courtKey => $courtLabel) {
            $courtSlots = [];
            
            foreach ($allSlots as $slot) {
                $startDateTime = Carbon::parse($this->booking_date . ' ' . $slot['start']);
                $endDateTime = Carbon::parse($this->booking_date . ' ' . $slot['end']);
                
                // Check if this slot is available
                $isBooked = Booking::where('futsal_court', $courtKey)
                    ->where(function($query) use ($startDateTime, $endDateTime) {
                        $query->whereBetween('start_at', [$startDateTime, $endDateTime->subSecond()])
                              ->orWhereBetween('end_at', [$startDateTime->addSecond(), $endDateTime])
                              ->orWhere(function($q) use ($startDateTime, $endDateTime) {
                                  $q->where('start_at', '<=', $startDateTime)
                                    ->where('end_at', '>=', $endDateTime);
                              });
                    })->exists();
                
                if (!$isBooked) {
                    $courtSlots[] = $slot;
                }
            }
            
            if (count($courtSlots) > 0) {
                $this->available_slots[$courtKey] = [
                    'label' => $courtLabel,
                    'slots' => $courtSlots
                ];
            }
        }
    }

    public function selectSlot($court, $startTime, $endTime)
    {
        $this->selected_court = $court;
        $this->selected_time_slot = [
            'start' => $startTime,
            'end' => $endTime
        ];
    }

    public function createBooking()
    {
        $this->validate();

        $startDateTime = Carbon::parse($this->booking_date . ' ' . $this->selected_time_slot['start']);
        $endDateTime = Carbon::parse($this->booking_date . ' ' . $this->selected_time_slot['end']);
        $now = Carbon::now();

        // Validasi: Tidak bisa booking di waktu yang sudah lewat
        if ($startDateTime->lte($now)) {
            Notification::make()
                ->title('⏰ Waktu Tidak Valid')
                ->body('Tidak dapat membuat booking untuk waktu yang sudah lewat. Silakan pilih waktu yang lebih dari sekarang.')
                ->warning()
                ->send();
            
            $this->checkAvailableSlots();
            $this->reset(['selected_court', 'selected_time_slot']);
            return;
        }

        // Double check availability
        $overlapping = Booking::where('futsal_court', $this->selected_court)
            ->where(function($query) use ($startDateTime, $endDateTime) {
                $query->whereBetween('start_at', [$startDateTime, $endDateTime->copy()->subSecond()])
                      ->orWhereBetween('end_at', [$startDateTime->copy()->addSecond(), $endDateTime])
                      ->orWhere(function($q) use ($startDateTime, $endDateTime) {
                          $q->where('start_at', '<=', $startDateTime)
                            ->where('end_at', '>=', $endDateTime);
                      });
            })->exists();

        if ($overlapping) {
            Notification::make()
                ->title('❌ Booking Gagal')
                ->body('Slot waktu ini sudah dibooking oleh customer lain. Silakan pilih slot lain.')
                ->danger()
                ->send();
            
            $this->checkAvailableSlots();
            return;
        }

        Booking::create([
            'name' => $this->name,
            'futsal_court' => $this->selected_court,
            'start_at' => $startDateTime,
            'end_at' => $endDateTime,
            'price' => $this->price,
            'phone' => $this->phone,
            'notes' => $this->notes,
        ]);
        
        $totalPrice = $this->price * $this->duration;
        
        Notification::make()
            ->title('✅ Booking Berhasil!')
            ->body("Booking {$this->selected_court} berhasil dibuat untuk {$this->name}. Total: Rp " . number_format($totalPrice, 0, ',', '.'))
            ->success()
            ->duration(5000)
            ->send();
        
        // Reset form
        $this->reset(['duration', 'selected_court', 'selected_time_slot', 'name', 'phone', 'notes']);
        $this->price = 150000;
        $this->available_slots = [];
        
        // Redirect to refresh the page
        return redirect()->route('filament.admin.pages.booking-management');
    }

    public function render()
    {
        return view('booking-futsal::filament.pages.booking-form');
    }
}