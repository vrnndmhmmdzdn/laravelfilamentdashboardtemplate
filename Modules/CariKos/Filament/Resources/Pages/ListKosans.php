<?php

namespace Modules\CariKos\Filament\Resources\Pages;

use Modules\CariKos\Filament\Resources\KosanResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListKosans extends ListRecords
{
    protected static string $resource = KosanResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
