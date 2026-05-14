<?php

namespace Modules\Tutorial\Filament\Resources;

use Modules\Tutorial\Filament\Resources\Pages\CreateTutorial;
use Modules\Tutorial\Filament\Resources\Pages\EditTutorial;
use Modules\Tutorial\Filament\Resources\Pages\ListTutorials;
use Modules\Tutorial\Filament\Resources\RelationManagers\TutorialVideoRelationManager;
use Modules\Tutorial\Filament\Resources\Schemas\TutorialForm;
use Modules\Tutorial\Filament\Resources\Tables\TutorialsTable;
use Modules\Tutorial\Models\Tutorial;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class TutorialResource extends Resource
{
    protected static ?string $model = Tutorial::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static string | UnitEnum | null $navigationGroup = 'Tutorial (LMS)';

    protected static ?string $navigationLabel = 'CRUD Tutorial';

    protected static ?int $navigationSort = 1;

    public static function form(Schema $schema): Schema
    {
        return TutorialForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return TutorialsTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            RelationManagers\TutorialVideoRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListTutorials::route('/'),
            'create' => CreateTutorial::route('/create'),
            'edit' => EditTutorial::route('/{record}/edit'),
        ];
    }

    public static function getUrl(?string $name = null, array $parameters = [], bool $isAbsolute = true, ?string $panel = null, ?\Illuminate\Database\Eloquent\Model $tenant = null, bool $shouldGuessMissingParameters = false): string
    {
        if ($name === 'video-view') {
            $tutorialId = $parameters['tutorial'] ?? $parameters[0] ?? null;
            return url('/admin/tutorial-video-view?tutorial=' . $tutorialId);
        }
        
        return parent::getUrl($name, $parameters, $isAbsolute, $panel, $tenant, $shouldGuessMissingParameters);
    }
}
