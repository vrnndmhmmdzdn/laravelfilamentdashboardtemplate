<?php

namespace Modules\TryoutOnline\Filament\Resources\TryoutPackages;

use Modules\TryoutOnline\Filament\Resources\TryoutPackages\Pages\CreateTryoutPackage;
use Modules\TryoutOnline\Filament\Resources\TryoutPackages\Pages\EditTryoutPackage;
use Modules\TryoutOnline\Filament\Resources\TryoutPackages\Pages\ListTryoutPackages;
use Modules\TryoutOnline\Filament\Resources\TryoutPackages\RelationManagers\QuestionsRelationManager;
use Modules\TryoutOnline\Filament\Resources\TryoutPackages\Schemas\TryoutPackageForm;
use Modules\TryoutOnline\Filament\Resources\TryoutPackages\Tables\TryoutPackagesTable;
use Modules\TryoutOnline\Models\TryoutPackage;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class TryoutPackageResource extends Resource
{
    protected static ?string $model = TryoutPackage::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;
    
    protected static string | UnitEnum | null $navigationGroup = 'Try Out';

    protected static ?string $modelLabel = 'Paket Try Out';

    protected static ?string $pluralModelLabel = 'Paket Try Out';

    protected static ?string $navigationLabel = 'Paket Try Out';

    public static function form(Schema $schema): Schema
    {
        return TryoutPackageForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return TryoutPackagesTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            QuestionsRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListTryoutPackages::route('/'),
            'create' => CreateTryoutPackage::route('/create'),
            'edit' => EditTryoutPackage::route('/{record}/edit'),
        ];
    }
}
