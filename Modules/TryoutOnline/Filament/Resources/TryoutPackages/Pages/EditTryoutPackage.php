<?php

namespace Modules\TryoutOnline\Filament\Resources\TryoutPackages\Pages;

use Modules\TryoutOnline\Filament\Resources\TryoutPackages\TryoutPackageResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditTryoutPackage extends EditRecord
{
    protected static string $resource = TryoutPackageResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
