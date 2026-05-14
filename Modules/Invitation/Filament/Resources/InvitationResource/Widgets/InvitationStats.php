<?php

namespace Modules\Invitation\Filament\Resources\InvitationResource\Widgets;

use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use Modules\Invitation\Models\Invitation;

class InvitationStats extends BaseWidget
{
    public ?Invitation $record = null;

    protected function getStats(): array
    {
        if (!$this->record) {
            return [];
        }

        return [
            Stat::make('Total Views', $this->record->view_count)
                ->description('Jumlah pengunjung')
                ->icon('heroicon-o-eye')
                ->color('info'),

            Stat::make('Total RSVP', $this->record->guests()->count())
                ->description('Jumlah tamu yang RSVP')
                ->icon('heroicon-o-users')
                ->color('success'),

            Stat::make('Akan Hadir', $this->record->getTotalConfirmedGuests())
                ->description('Jumlah tamu yang hadir')
                ->icon('heroicon-o-check-circle')
                ->color('success'),

            Stat::make('Tidak Hadir', $this->record->notAttendingGuests()->count())
                ->description('Jumlah tamu tidak hadir')
                ->icon('heroicon-o-x-circle')
                ->color('danger'),
        ];
    }
}
