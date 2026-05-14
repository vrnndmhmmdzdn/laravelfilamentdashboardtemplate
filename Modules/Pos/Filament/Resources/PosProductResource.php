<?php

namespace Modules\Pos\Filament\Resources;

use Modules\Pos\Filament\Resources\Pages\CreatePosProduct;
use Modules\Pos\Filament\Resources\Pages\EditPosProduct;
use Modules\Pos\Filament\Resources\Pages\ListPosProducts;
use Modules\Pos\Filament\Resources\Schemas\PosProductForm;
use Modules\Pos\Filament\Resources\Tables\PosProductsTable;
use Modules\Pos\Models\PosProduct;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class PosProductResource extends Resource
{
    protected static ?string $model = PosProduct::class;

     protected static string | UnitEnum | null $navigationGroup = 'Point of Sale';

    protected static ?string $navigationLabel = 'CRUD Produk';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    public static function form(Schema $schema): Schema
    {
        return PosProductForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return PosProductsTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            RelationManagers\VariantTypesRelationManager::class,
            RelationManagers\VariantOptionsRelationManager::class,
            RelationManagers\PosProductSkusRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListPosProducts::route('/'),
            'create' => CreatePosProduct::route('/create'),
            'edit' => EditPosProduct::route('/{record}/edit'),
        ];
    }
}
