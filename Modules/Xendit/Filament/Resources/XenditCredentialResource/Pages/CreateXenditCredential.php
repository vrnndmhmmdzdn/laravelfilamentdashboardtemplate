<?php

namespace Modules\Xendit\Filament\Resources\XenditCredentialResource\Pages;

use Modules\Xendit\Filament\Resources\XenditCredentialResource;
use Filament\Resources\Pages\CreateRecord;

class CreateXenditCredential extends CreateRecord
{
    protected static string $resource = XenditCredentialResource::class;

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
