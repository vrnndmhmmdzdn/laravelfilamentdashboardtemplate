<?php

namespace Modules\Xendit\Filament\Resources;

use BackedEnum;
use Filament\Schemas\Schema;
use Filament\Tables\Table;
use Filament\Resources\Resource;
use Modules\Xendit\Models\XenditTransaction;
use Modules\Xendit\Filament\Resources\XenditTransactionResource\Pages;
use Modules\Xendit\Filament\Resources\XenditTransactionResource\Schemas\XenditTransactionForm;
use Modules\Xendit\Filament\Resources\XenditTransactionResource\Tables\XenditTransactionTable;
use Modules\Xendit\Filament\Resources\XenditTransactionResource\Infolists\XenditTransactionInfolist;
use UnitEnum;

class XenditTransactionResource extends Resource
{
    protected static ?string $model = XenditTransaction::class;

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-banknotes';

    protected static ?string $navigationLabel = 'Xendit Transactions';

    protected static ?string $modelLabel = 'Xendit Transaction';

    protected static ?string $pluralModelLabel = 'Xendit Transactions';

    protected static string|UnitEnum|null $navigationGroup = 'Xendit';

    protected static ?int $navigationSort = 2;

    public static function form(Schema $schema): Schema
    {
        return XenditTransactionForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return XenditTransactionTable::configure($table);
    }

    public static function infolist(Schema $schema): Schema
    {
        return XenditTransactionInfolist::configure($schema);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListXenditTransactions::route('/'),
            'create' => Pages\CreateXenditTransaction::route('/create'),
            'view' => Pages\ViewXenditTransaction::route('/{record}'),
        ];
    }

    public static function canCreate(): bool
    {
        return true; // Enable create untuk sample penggunaan
    }

    public static function canEdit($record): bool
    {
        return false; // Transactions read-only
    }

    public static function canDelete($record): bool
    {
        return false; // Transactions tidak bisa dihapus
    }
}
