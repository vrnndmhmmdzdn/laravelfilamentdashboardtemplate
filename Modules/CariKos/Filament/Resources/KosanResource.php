<?php

namespace Modules\CariKos\Filament\Resources;

use Modules\CariKos\Filament\Resources\Pages\CreateKosan;
use Modules\CariKos\Filament\Resources\Pages\EditKosan;
use Modules\CariKos\Filament\Resources\Pages\ListKosans;
use Modules\CariKos\Filament\Resources\Schemas\KosanForm;
use Modules\CariKos\Filament\Resources\Tables\KosansTable;
use Modules\CariKos\Models\Kosan;
use BackedEnum;
use UnitEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class KosanResource extends Resource
{
    protected static ?string $model = Kosan::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static string | UnitEnum | null $navigationGroup = 'Cari Kosan';

    protected static ?string $navigationLabel = 'CRUD Kosan';

    public static function form(Schema $schema): Schema
    {
        return KosanForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return KosansTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListKosans::route('/'),
            'create' => CreateKosan::route('/create'),
            'edit' => EditKosan::route('/{record}/edit'),
        ];
    }

    public static function getRecordRouteBindingEloquentQuery(): Builder
    {
        return parent::getRecordRouteBindingEloquentQuery()
            ->withoutGlobalScopes([
                SoftDeletingScope::class,
            ]);
    }
}
