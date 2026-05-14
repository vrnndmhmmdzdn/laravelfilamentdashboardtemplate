<?php

namespace Modules\GuruLes\Filament\Resources\Pages;

use Modules\GuruLes\Filament\Resources\GuruLesResource;
use Filament\Actions\DeleteAction;
use Filament\Actions\ForceDeleteAction;
use Filament\Actions\RestoreAction;
use Filament\Resources\Pages\EditRecord;

class EditGuruLes extends EditRecord
{
    protected static string $resource = GuruLesResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
            ForceDeleteAction::make(),
            RestoreAction::make(),
        ];
    }
}
