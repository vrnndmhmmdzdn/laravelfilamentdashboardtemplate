<?php

namespace Modules\Xendit\Filament\Resources\XenditTransactionResource\Pages;

use Modules\Xendit\Filament\Resources\XenditTransactionResource;
use Filament\Resources\Pages\ListRecords;
use Filament\Actions;

class ListXenditTransactions extends ListRecords
{
    protected static string $resource = XenditTransactionResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
