<?php

namespace Modules\Xendit\Filament\Resources\XenditCredentialResource\Pages;

use Modules\Xendit\Filament\Resources\XenditCredentialResource;
use Filament\Resources\Pages\ListRecords;
use Filament\Actions;

class ListXenditCredentials extends ListRecords
{
    protected static string $resource = XenditCredentialResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
