<?php

namespace Modules\Maps\Filament\Resources;

use Modules\Maps\Filament\Resources\Pages\CreateLocation;
use Modules\Maps\Filament\Resources\Pages\EditLocation;
use Modules\Maps\Filament\Resources\Pages\ListLocations;
use Modules\Maps\Filament\Resources\Pages;
use Modules\Maps\Filament\Resources\Schemas\LocationForm;
use Modules\Maps\Filament\Resources\Tables\LocationsTable;
use Modules\Maps\Models\Location;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use UnitEnum;

class LocationResource extends Resource
{
    protected static ?string $model = Location::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::MapPin;

    protected static string | UnitEnum | null $navigationGroup = 'Maps';

    protected static ?string $recordTitleAttribute = 'location';

    protected static ?string $navigationLabel = 'CRUD Location';

    protected static ?int $navigationSort = 1;

    public static function form(Schema $schema): Schema
    {
        return LocationForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return LocationsTable::configure($table);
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
            'index' => ListLocations::route('/'),
            'create' => CreateLocation::route('/create'),
            'edit' => EditLocation::route('/{record}/edit')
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
