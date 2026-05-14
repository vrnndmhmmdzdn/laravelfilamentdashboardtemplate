<?php

namespace Modules\BookingFutsal\Filament\Pages;

use Filament\Pages\Page;
use UnitEnum;
use BackedEnum;
use Filament\Support\Icons\Heroicon;
use Modules\BookingFutsal\Models\Booking;
use Carbon\Carbon;
use Filament\Actions\Action;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\TimePicker;
use Filament\Forms\Components\DatePicker;
use Filament\Schemas\Concerns\InteractsWithSchemas;
use Filament\Schemas\Contracts\HasSchemas;
use Filament\Schemas\Schema;
use Filament\Notifications\Notification;

class BookingCalendar extends Page implements HasSchemas
{
    use InteractsWithSchemas;
    
    protected string $view = 'booking-futsal::filament.pages.booking-calendar';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::Calendar;

    protected static ?string $navigationLabel = 'Kalender';

    protected static string | UnitEnum | null $navigationGroup = 'Booking Futsal';

    protected static ?int $navigationSort = 1;

    public $currentDate;
    public $selectedDate;
    
    // Form properties
    public ?array $data = [];

    public function mount()
    {
        $this->currentDate = Carbon::now();
        $this->selectedDate = Carbon::now()->format('Y-m-d');
    }

    public function form(Schema $schema): Schema
    {
        return $schema
            ->schema([
                DatePicker::make('booking_date')
                    ->label('Tanggal Booking')
                    ->default($this->selectedDate)
                    ->required(),
                TextInput::make('name')
                    ->label('Nama Tim')
                    ->required()
                    ->maxLength(255),
                TimePicker::make('start_time')
                    ->label('Jam Mulai')
                    ->required(),
                TimePicker::make('end_time')
                    ->label('Jam Selesai')
                    ->required()
                    ->after('start_time'),
            ])
            ->statePath('data');
    }

    public function createBooking(array $data): void
    {
        $startDateTime = Carbon::parse($data['booking_date'] . ' ' . $data['start_time']);
        $endDateTime = Carbon::parse($data['booking_date'] . ' ' . $data['end_time']);

        // Check for overlapping bookings
        $overlapping = Booking::where(function($query) use ($startDateTime, $endDateTime) {
            $query->whereBetween('start_at', [$startDateTime, $endDateTime])
                  ->orWhereBetween('end_at', [$startDateTime, $endDateTime])
                  ->orWhere(function($q) use ($startDateTime, $endDateTime) {
                      $q->where('start_at', '<=', $startDateTime)
                        ->where('end_at', '>=', $endDateTime);
                  });
        })->exists();

        if ($overlapping) {
            Notification::make()
                ->title('Booking Gagal')
                ->body('Waktu yang dipilih sudah ada booking lain.')
                ->danger()
                ->send();
            return;
        }

        Booking::create([
            'name' => $data['name'],
            'start_at' => $startDateTime,
            'end_at' => $endDateTime,
        ]);
        
        Notification::make()
            ->title('Booking Berhasil')
            ->body('Booking lapangan futsal berhasil dibuat!')
            ->success()
            ->send();
        
        // Dispatch event untuk refresh calendar
        $this->dispatch('booking-created');
    }

    public function previousMonth()
    {
        $this->currentDate = Carbon::parse($this->currentDate)->subMonth();
    }

    public function nextMonth()
    {
        $this->currentDate = Carbon::parse($this->currentDate)->addMonth();
    }

    public function selectDate($date)
    {
        $this->selectedDate = $date;
    }

    public function getCurrentDate()
    {
        return $this->currentDate;
    }

    public function getSelectedDate()
    {
        return $this->selectedDate;
    }

    // Computed property untuk mendapatkan semua bookings
    public function getBookingsProperty()
    {
        return Booking::orderBy('start_at')
            ->get()
            ->map(function ($booking) {
                return [
                    'id' => $booking->id,
                    'title' => $booking->name, // Pastikan ini benar-benar cuma nama
                    'start' => $booking->start_at->format('Y-m-d\TH:i:s'), // Format ISO 8601
                    'end' => $booking->end_at->format('Y-m-d\TH:i:s'), // Format ISO 8601
                    'extendedProps' => [
                        'duration' => $booking->duration,
                        'time_range' => $booking->time_range,
                        'futsal_court' => $booking->futsal_court,
                        'price' => $booking->price,
                        'total_price' => $booking->total_price,
                        'phone' => $booking->phone,
                        'notes' => $booking->notes,
                    ],
                    'backgroundColor' => '#10b981',
                    'borderColor' => '#059669',
                    'textColor' => '#ffffff',
                ];
            })
            ->toArray();
    }

    // Method untuk mendapatkan bookings dalam format JSON
    public function getBookingsJson()
    {
        return json_encode($this->bookings);
    }
}