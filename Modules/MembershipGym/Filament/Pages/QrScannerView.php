<?php

namespace Modules\MembershipGym\Filament\Pages;

use Filament\Pages\Page;
use UnitEnum;
use BackedEnum;
use Filament\Support\Icons\Heroicon;
use Modules\MembershipGym\Models\Member;
use Modules\MembershipGym\Models\MemberAttendance;
use Filament\Notifications\Notification;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class QrScannerView extends Page
{
    protected string $view = 'membership-gym::filament.pages.qr-scanner-view';

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-qr-code';

    protected static ?string $navigationLabel = 'Scan Digital Card';

    protected static string | UnitEnum | null $navigationGroup = 'Membership Gym';

    protected static ?int $navigationSort = 2;

    protected static ?string $slug = 'qr-scanner';

    // Properties untuk scanner
    public $isScanning = false;
    public $showConfirmation = false;
    public $showError = false;
    public $memberData = null;
    public $errorMessage = '';
    public $successMessage = '';

    public function mount()
    {
        $this->resetScannerState();
    }

    public function resetScannerState()
    {
        $this->isScanning = false;
        $this->showConfirmation = false;
        $this->showError = false;
        $this->memberData = null;
        $this->errorMessage = '';
        $this->successMessage = '';
    }

    public function startScanning()
    {
        $this->resetScannerState();
        $this->isScanning = true;
        $this->dispatch('scanner-start');
    }

    public function stopScanning()
    {
        $this->isScanning = false;
        $this->dispatch('scanner-stop');
    }

    public function processQrCode($qrData)
    {
        try {
            // Add debug logging
            \Log::info('Processing QR Code: ' . $qrData);
            
            $this->stopScanning();

            // Validate input
            if (empty($qrData)) {
                $this->showErrorMessage('QR Code tidak boleh kosong');
                return;
            }

            // Parse QR data - assuming format: "member_id:UUID" or just "member_id"
            $memberId = $this->extractMemberIdFromQr($qrData);
            
            \Log::info('Extracted Member ID: ' . $memberId);
            
            if (!$memberId) {
                // Try to find by UUID if not numeric
                $member = Member::where('uuid', $qrData)->first();
                if (!$member) {
                    $this->showErrorMessage('QR Code tidak valid atau tidak dapat dibaca');
                    return;
                }
            } else {
                // Cari member berdasarkan ID atau UUID
                $member = Member::where('id', $memberId)
                              ->orWhere('uuid', $qrData)
                              ->first();

                if (!$member) {
                    $this->showErrorMessage('Member tidak ditemukan dalam database');
                    return;
                }
            }

            \Log::info('Member found: ' . $member->name);

            // Hitung jumlah attendance saat ini
            $currentAttendance = MemberAttendance::where('member_id', $member->id)->count();
            
            // Validasi apakah masih bisa masuk gym
            if ($currentAttendance >= $member->total_meetings) {
                $this->showErrorMessage(
                    "Member {$member->name} telah mencapai batas maksimal kehadiran ({$member->total_meetings} pertemuan). Tidak dapat masuk ke gym."
                );
                return;
            }

            // Cek apakah sudah absen hari ini
            $todayAttendance = MemberAttendance::where('member_id', $member->id)
                                             ->whereDate('attended_at', Carbon::today())
                                             ->first();

            if ($todayAttendance) {
                $this->showErrorMessage(
                    "Member {$member->name} sudah melakukan absensi hari ini pada " . 
                    $todayAttendance->attended_at->format('H:i:s')
                );
                return;
            }

            // Set data member untuk konfirmasi
            $this->memberData = [
                'id' => $member->id,
                'name' => $member->name,
                'uuid' => $member->uuid,
                'package' => $member->package,
                'current_attendance' => $currentAttendance,
                'total_meetings' => $member->total_meetings,
                'remaining_meetings' => $member->total_meetings - $currentAttendance
            ];

            $this->showConfirmation = true;

        } catch (\Exception $e) {
            \Log::error('QR Processing Error: ' . $e->getMessage());
            $this->showErrorMessage('Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    public function confirmAttendance()
    {
        try {
            if (!$this->memberData) {
                $this->showErrorMessage('Data member tidak valid');
                return;
            }

            DB::beginTransaction();

            // Insert attendance record
            MemberAttendance::create([
                'member_id' => $this->memberData['id'],
                'attended_at' => Carbon::now()
            ]);

            DB::commit();

            $this->successMessage = "Berhasil! Member {$this->memberData['name']} telah dicatat kehadirannya.";
            
            // Show success notification
            Notification::make()
                ->title('Attendance Berhasil Dicatat')
                ->body("Member {$this->memberData['name']} berhasil masuk gym")
                ->success()
                ->send();

            // Reset state after success
            $this->resetScannerState();

        } catch (\Exception $e) {
            DB::rollBack();
            $this->showErrorMessage('Gagal menyimpan attendance: ' . $e->getMessage());
        }
    }

    public function cancelConfirmation()
    {
        $this->resetScannerState();
    }

    private function extractMemberIdFromQr($qrData)
    {
        // Try different QR formats
        if (is_numeric($qrData)) {
            return $qrData;
        }

        // Format: "member_id:UUID"
        if (strpos($qrData, ':') !== false) {
            $parts = explode(':', $qrData);
            if (count($parts) >= 2 && is_numeric($parts[0])) {
                return $parts[0];
            }
        }

        // Format: "MEMBER-UUID" or just UUID
        if (strlen($qrData) > 10) {
            return null; // Will search by UUID in processQrCode
        }

        return null;
    }

    private function showErrorMessage($message)
    {
        $this->errorMessage = $message;
        $this->showError = true;
        $this->showConfirmation = false;
        
        Notification::make()
            ->title('Error')
            ->body($message)
            ->danger()
            ->send();
    }

    public function closeError()
    {
        $this->showError = false;
        $this->errorMessage = '';
    }

    public function closeSuccess()
    {
        $this->successMessage = '';
    }
}