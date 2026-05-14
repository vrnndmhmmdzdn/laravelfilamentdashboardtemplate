<?php

namespace Modules\Xendit\Filament\Resources\XenditCredentialResource\Schemas;

use Filament\Forms;
use Filament\Schemas\Schema;
use Filament\Schemas\Components\Section;

class XenditCredentialForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Informasi Dasar')
                    ->schema([
                        Forms\Components\TextInput::make('name')
                            ->label('Nama Konfigurasi')
                            ->required()
                            ->maxLength(255)
                            ->default('Default')
                            ->helperText('Nama untuk identifikasi credential ini'),

                        Forms\Components\Select::make('environment')
                            ->label('Environment')
                            ->options([
                                'sandbox' => 'Sandbox (Testing)',
                                'production' => 'Production (Live)',
                            ])
                            ->required()
                            ->default('sandbox')
                            ->live()
                            ->helperText('Pilih environment Xendit'),

                        Forms\Components\Toggle::make('is_active')
                            ->label('Aktif')
                            ->default(false)
                            ->helperText('Hanya satu credential yang bisa aktif per environment'),
                    ])
                    ->columns(3),

                Section::make('API Credentials')
                    ->description('Masukkan credential dari Xendit Dashboard')
                    ->schema([
                        Forms\Components\TextInput::make('api_key')
                            ->label('API Key (Secret Key)')
                            ->required()
                            ->password()
                            ->revealable()
                            ->maxLength(255)
                            ->helperText('Secret Key dari Xendit (akan dienkripsi)')
                            ->disabled(fn ($record) => config('xendit.demo_mode') && $record !== null && !empty($record->getRawOriginal('api_key')))
                            ->dehydrated(),

                        Forms\Components\TextInput::make('public_key')
                            ->label('Public Key')
                            ->password()
                            ->revealable()
                            ->maxLength(255)
                            ->helperText('Public Key dari Xendit (akan dienkripsi)')
                            ->disabled(fn ($record) => config('xendit.demo_mode') && $record !== null && !empty($record->getRawOriginal('public_key')))
                            ->dehydrated(),

                        Forms\Components\TextInput::make('webhook_token')
                            ->label('Webhook Verification Token')
                            ->password()
                            ->revealable()
                            ->maxLength(255)
                            ->helperText('Token untuk verifikasi webhook dari Xendit (akan dienkripsi)')
                            ->disabled(fn ($record) => config('xendit.demo_mode') && $record !== null && !empty($record->getRawOriginal('webhook_token')))
                            ->dehydrated(),

                        Forms\Components\Placeholder::make('credential_notice')
                            ->label('')
                            ->content('⚠️ Karena ini adalah web demo, kami kunci credentialnya. Jika Anda sudah membeli template ini, bisa mengubahnya di file konfigurasi.')
                            ->visible(fn ($record) => config('xendit.demo_mode') && $record !== null && !empty($record->getRawOriginal('api_key'))),
                    ])
                    ->columns(1),

                Section::make('URL Configuration')
                    ->description('Konfigurasi URL untuk callback dan redirect')
                    ->schema([
                        Forms\Components\TextInput::make('callback_url')
                            ->label('Callback URL')
                            ->url()
                            ->maxLength(255)
                            ->placeholder('https://yourdomain.com/xendit/callback')
                            ->helperText('URL untuk menerima callback dari Xendit'),

                        Forms\Components\TextInput::make('success_redirect_url')
                            ->label('Success Redirect URL')
                            ->url()
                            ->maxLength(255)
                            ->placeholder('https://yourdomain.com/payment/success')
                            ->helperText('URL ketika pembayaran berhasil'),

                        Forms\Components\TextInput::make('failure_redirect_url')
                            ->label('Failure Redirect URL')
                            ->url()
                            ->maxLength(255)
                            ->placeholder('https://yourdomain.com/payment/failure')
                            ->helperText('URL ketika pembayaran gagal'),
                    ])
                    ->columns(2),

                Section::make('Catatan')
                    ->schema([
                        Forms\Components\Textarea::make('notes')
                            ->label('Catatan')
                            ->rows(3)
                            ->maxLength(65535)
                            ->columnSpanFull()
                            ->helperText('Catatan tambahan untuk credential ini'),
                    ]),
            ])->columns(1);
    }
}
