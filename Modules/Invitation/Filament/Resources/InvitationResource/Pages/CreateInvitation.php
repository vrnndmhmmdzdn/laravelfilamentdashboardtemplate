<?php

namespace Modules\Invitation\Filament\Resources\InvitationResource\Pages;

use Filament\Resources\Pages\CreateRecord;
use Modules\Invitation\Filament\Resources\InvitationResource;

class CreateInvitation extends CreateRecord
{
    protected static string $resource = InvitationResource::class;

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('edit', ['record' => $this->record]);
    }
}
