<?php

namespace Modules\TryoutOnline\Filament\Resources\TryoutPackages\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Schema;

class TryoutPackageForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Informasi Paket')
                    ->schema([
                        TextInput::make('title')
                            ->label('Judul Paket')
                            ->placeholder('Contoh: Try Out UTBK 2025 - Paket 1')
                            ->required()
                            ->maxLength(255),
                        Textarea::make('description')
                            ->label('Deskripsi')
                            ->placeholder('Deskripsi singkat tentang paket try out ini')
                            ->rows(3)
                            ->columnSpanFull(),
                    ]),
                Section::make('Pengaturan Ujian')
                    ->schema([
                        Grid::make(3)
                            ->schema([
                                TextInput::make('duration_minutes')
                                    ->label('Durasi (menit)')
                                    ->placeholder('120')
                                    ->numeric()
                                    ->minValue(1)
                                    ->maxValue(480)
                                    ->suffix('menit')
                                    ->required(),
                                TextInput::make('passing_grade')
                                    ->label('Passing Grade')
                                    ->placeholder('70')
                                    ->numeric()
                                    ->minValue(0)
                                    ->maxValue(100)
                                    ->suffix('%')
                                    ->default(70),
                                Toggle::make('is_active')
                                    ->label('Aktif')
                                    ->helperText('Paket yang aktif akan muncul di halaman try out')
                                    ->default(true)
                                    ->inline(false),
                            ]),
                    ]),
            ]);
    }
}
