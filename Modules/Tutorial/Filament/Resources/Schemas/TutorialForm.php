<?php

namespace Modules\Tutorial\Filament\Resources\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class TutorialForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->required(),
            ]);
    }
}
