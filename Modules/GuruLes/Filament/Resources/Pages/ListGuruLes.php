<?php

namespace Modules\GuruLes\Filament\Resources\Pages;

use Modules\GuruLes\Filament\Resources\GuruLesResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListGuruLes extends ListRecords
{
    protected static string $resource = GuruLesResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
