<?php

namespace Modules\Invitation\Filament\Resources\InvitationResource\Schemas;

use Filament\Forms;
use Filament\Schemas\Schema;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Illuminate\Support\Str;

class InvitationForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Tabs::make('Menu Undangan')
                    ->persistTabInQueryString()
                    ->tabs([
                        Tab::make('Dasar')
                            ->schema([
                                Section::make('Informasi Dasar')
                                    ->schema([
                                        Forms\Components\TextInput::make('title')
                                            ->label('Judul Undangan')
                                            ->required()
                                            ->maxLength(255)
                                            ->live(onBlur: true)
                                            ->afterStateUpdated(function (Get $get, Set $set, ?string $state) {
                                                if (!$get('slug')) {
                                                    $set('slug', Str::slug($state . '-' . Str::random(6)));
                                                }
                                            }),

                                        Forms\Components\TextInput::make('slug')
                                            ->label('Slug URL')
                                            ->required()
                                            ->maxLength(255)
                                            ->unique(ignoreRecord: true)
                                            ->helperText('URL unik untuk undangan ini'),

                                        Forms\Components\Select::make('theme')
                                            ->label('Tema')
                                            ->options(config('invitation.themes'))
                                            ->required()
                                            ->default('elegant'),

                                        Forms\Components\Toggle::make('is_active')
                                            ->label('Aktif')
                                            ->inline(false)
                                            ->default(true),
                                    ])
                                    ->columns(2),
                            ]),

                        Tab::make('Mempelai')
                            ->schema([
                                Section::make('Detail Mempelai')
                                    ->schema([
                                        Forms\Components\TextInput::make('groom_name')
                                            ->label('Nama Mempelai Pria')
                                            ->maxLength(255),

                                        Forms\Components\TextInput::make('bride_name')
                                            ->label('Nama Mempelai Wanita')
                                            ->maxLength(255),

                                        Forms\Components\FileUpload::make('groom_photo')
                                            ->label('Foto Mempelai Pria')
                                            ->image()
                                            ->disk('public')
                                            ->directory('invitations/photos')
                                            ->visibility('public')
                                            ->maxSize(2048),

                                        Forms\Components\FileUpload::make('bride_photo')
                                            ->label('Foto Mempelai Wanita')
                                            ->image()
                                            ->disk('public')
                                            ->directory('invitations/photos')
                                            ->visibility('public')
                                            ->maxSize(2048),

                                        Forms\Components\Textarea::make('description')
                                            ->label('Deskripsi')
                                            ->rows(3)
                                            ->columnSpanFull(),
                                    ])
                                    ->columns(2),
                            ]),

                        Tab::make('Akad')
                            ->schema([
                                Section::make('Akad Nikah')
                                    ->schema([
                                        Forms\Components\DateTimePicker::make('wedding_date')
                                            ->label('Tanggal Akad')
                                            ->native(false),

                                        Forms\Components\TimePicker::make('wedding_time')
                                            ->label('Waktu Mulai')
                                            ->seconds(false),

                                        Forms\Components\TimePicker::make('wedding_end_time')
                                            ->label('Waktu Selesai')
                                            ->seconds(false),

                                        Forms\Components\TextInput::make('wedding_venue_name')
                                            ->label('Nama Tempat Akad')
                                            ->maxLength(255),

                                        Forms\Components\Textarea::make('wedding_venue_address')
                                            ->label('Alamat Tempat Akad')
                                            ->rows(2)
                                            ->columnSpanFull(),
                                    ])
                                    ->columns(2),
                            ]),

                        Tab::make('Resepsi')
                            ->schema([
                                Section::make('Resepsi')
                                    ->schema([
                                        Forms\Components\DateTimePicker::make('reception_date')
                                            ->label('Tanggal Resepsi')
                                            ->native(false),

                                        Forms\Components\TimePicker::make('reception_time')
                                            ->label('Waktu Mulai')
                                            ->seconds(false),

                                        Forms\Components\TimePicker::make('reception_end_time')
                                            ->label('Waktu Selesai')
                                            ->seconds(false),

                                        Forms\Components\TextInput::make('venue_name')
                                            ->label('Nama Tempat Resepsi')
                                            ->maxLength(255),

                                        Forms\Components\Textarea::make('venue_address')
                                            ->label('Alamat Lengkap')
                                            ->rows(2)
                                            ->columnSpanFull(),

                                        Forms\Components\TextInput::make('venue_map_url')
                                            ->label('Google Maps URL')
                                            ->url()
                                            ->helperText('Link Google Maps untuk embed')
                                            ->columnSpanFull(),

                                        Forms\Components\TextInput::make('venue_latitude')
                                            ->label('Latitude')
                                            ->numeric(),

                                        Forms\Components\TextInput::make('venue_longitude')
                                            ->label('Longitude')
                                            ->numeric(),
                                    ])
                                    ->columns(2),
                            ]),

                        Tab::make('Media')
                            ->schema([
                                Section::make('Media')
                                    ->schema([
                                        Forms\Components\FileUpload::make('cover_image')
                                            ->label('Cover Image')
                                            ->image()
                                            ->disk('public')
                                            ->directory('invitations/covers')
                                            ->visibility('public')
                                            ->maxSize(2048)
                                            ->columnSpanFull(),

                                        Forms\Components\FileUpload::make('background_music')
                                            ->label('Background Music')
                                            ->acceptedFileTypes(['audio/mpeg', 'audio/mp3'])
                                            ->disk('public')
                                            ->directory('invitations/music')
                                            ->visibility('public')
                                            ->maxSize(5120)
                                            ->columnSpanFull(),
                                    ]),
                            ]),

                        Tab::make('Tambahan')
                            ->schema([
                                Section::make('Informasi Tambahan')
                                    ->schema([
                                        Forms\Components\Textarea::make('dress_code')
                                            ->label('Dress Code')
                                            ->rows(2),

                                        Forms\Components\Textarea::make('additional_info')
                                            ->label('Informasi Tambahan')
                                            ->rows(3),
                                    ])
                                    ->columns(2),
                            ]),

                        Tab::make('Pengaturan')
                            ->schema([
                                Section::make('Pengaturan Fitur')
                                    ->schema([
                                        Forms\Components\Toggle::make('enable_rsvp')
                                            ->label('Aktifkan RSVP')
                                            ->default(true)
                                            ->live(),

                                        Forms\Components\Toggle::make('show_rsvp_public')
                                            ->label('Tampilkan Ucapan RSVP ke Publik')
                                            ->default(false)
                                            ->visible(fn(Get $get) => $get('enable_rsvp')),

                                        Forms\Components\DateTimePicker::make('rsvp_deadline')
                                            ->label('Batas Waktu RSVP')
                                            ->native(false)
                                            ->visible(fn(Get $get) => $get('enable_rsvp')),

                                        Forms\Components\Toggle::make('enable_gallery')
                                            ->label('Aktifkan Galeri Foto')
                                            ->default(true),

                                        Forms\Components\Toggle::make('enable_music')
                                            ->label('Aktifkan Background Music')
                                            ->default(true),
                                    ])
                                    ->columns(2),
                            ]),
                    ])
                    ->columnSpanFull(),
            ])->columns(1);
    }
}
