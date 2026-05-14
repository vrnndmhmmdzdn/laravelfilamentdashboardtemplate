<?php

namespace Modules\GuruLes\Filament\Resources;

use Modules\GuruLes\Filament\Resources\Pages\CreateGuruLes;
use Modules\GuruLes\Filament\Resources\Pages\EditGuruLes;
use Modules\GuruLes\Filament\Resources\Pages\ListGuruLes;
use Modules\GuruLes\Filament\Resources\Schemas\GuruLesForm;
use Modules\GuruLes\Filament\Resources\Tables\GuruLesTable;
use Modules\GuruLes\Models\GuruLes;
use BackedEnum;
use UnitEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class GuruLesResource extends Resource
{
    protected static ?string $model = GuruLes::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $navigationLabel = 'CRUD Guru Les';

    protected static string | UnitEnum | null $navigationGroup = 'Cari Guru Les';

    public static function form(Schema $schema): Schema
    {
        return GuruLesForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return GuruLesTable::configure($table);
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
            'index' => ListGuruLes::route('/'),
            'create' => CreateGuruLes::route('/create'),
            'edit' => EditGuruLes::route('/{record}/edit'),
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
