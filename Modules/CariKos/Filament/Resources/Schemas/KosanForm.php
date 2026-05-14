<?php

namespace Modules\CariKos\Filament\Resources\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;

class KosanForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('nama')
                    ->required(),
                TextInput::make('kota')
                    ->required(),
                Textarea::make('alamat')
                    ->required()
                    ->columnSpanFull(),
                TextInput::make('latitude')
                    ->numeric(),
                TextInput::make('longitude')
                    ->numeric(),
                TextInput::make('harga')
                    ->required()
                    ->numeric(),
                TextInput::make('jumlah_kamar')
                    ->required()
                    ->numeric(),
                TextInput::make('whatsapp')
                    ->required(),
            ]);
    }
}
