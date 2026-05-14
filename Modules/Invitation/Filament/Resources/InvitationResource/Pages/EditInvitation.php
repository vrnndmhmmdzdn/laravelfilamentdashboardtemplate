<?php

namespace Modules\Invitation\Filament\Resources\InvitationResource\Pages;

use Filament\Actions;
use Filament\Resources\Pages\EditRecord;
use Modules\Invitation\Filament\Resources\InvitationResource;
use Filament\Infolists\Infolist;
use Filament\Infolists\Components\Section;
use Filament\Infolists\Components\TextEntry;
use Filament\Infolists\Components\Grid;

class EditInvitation extends EditRecord
{
    protected static string $resource = InvitationResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\Action::make('view')
                ->label('Lihat Undangan')
                ->icon('heroicon-o-eye')
                ->url(fn (): string => route('invitation.show', $this->record->slug))
                ->openUrlInNewTab(),
            
            Actions\DeleteAction::make(),
        ];
    }

    protected function getRedirectUrl(): ?string
    {
        return null;
    }

    public function getFooterWidgets(): array
    {
        return [
            InvitationResource\Widgets\InvitationStats::class,
            InvitationResource\Widgets\InvitationGuestsList::class,
        ];
    }
}
