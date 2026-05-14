<?php

namespace Modules\CariKos\Filament\Resources\Pages;

use Modules\CariKos\Filament\Resources\KosanResource;
use Filament\Actions\DeleteAction;
use Filament\Actions\ForceDeleteAction;
use Filament\Actions\RestoreAction;
use Filament\Resources\Pages\EditRecord;

class EditKosan extends EditRecord
{
    protected static string $resource = KosanResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
            ForceDeleteAction::make(),
            RestoreAction::make(),
        ];
    }
}
