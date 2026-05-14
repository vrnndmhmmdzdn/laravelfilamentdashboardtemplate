<?php

namespace Modules\Xendit\Filament\Resources;

use BackedEnum;
use Filament\Schemas\Schema;
use Filament\Resources\Resource;
use Filament\Tables\Table;
use Modules\Xendit\Models\XenditCredential;
use Modules\Xendit\Filament\Resources\XenditCredentialResource\Pages;
use Modules\Xendit\Filament\Resources\XenditCredentialResource\Schemas\XenditCredentialForm;
use Modules\Xendit\Filament\Resources\XenditCredentialResource\Tables\XenditCredentialTable;
use UnitEnum;

class XenditCredentialResource extends Resource
{
    protected static ?string $model = XenditCredential::class;

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-credit-card';

    protected static ?string $navigationLabel = 'Xendit Credentials';

    protected static ?string $modelLabel = 'Xendit Credential';

    protected static ?string $pluralModelLabel = 'Xendit Credentials';

    protected static string|UnitEnum|null $navigationGroup = 'Xendit';

    protected static ?int $navigationSort = 1;

    public static function form(Schema $schema): Schema
    {
        return XenditCredentialForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return XenditCredentialTable::configure($table);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListXenditCredentials::route('/'),
            'create' => Pages\CreateXenditCredential::route('/create'),
            'edit' => Pages\EditXenditCredential::route('/{record}/edit'),
        ];
    }

    public static function getEloquentQuery(): \Illuminate\Database\Eloquent\Builder
    {
        return parent::getEloquentQuery()
            ->withoutGlobalScopes()
            ->with(['transactions']);
    }
}
