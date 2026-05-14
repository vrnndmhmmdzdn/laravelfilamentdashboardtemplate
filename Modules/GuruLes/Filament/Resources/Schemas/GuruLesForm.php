<?php

namespace Modules\GuruLes\Filament\Resources\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class GuruLesForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->required(),
               
                TextInput::make('subject')
                    ->required(),
                TextInput::make('latitude')
                    ->numeric(),
                TextInput::make('longitude')
                    ->numeric()
            ]);
    }
}
