<?php

namespace Modules\Invitation\Filament\Resources\InvitationResource\RelationManagers;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\CreateAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\TextInput;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class RecipientsRelationManager extends RelationManager
{
    protected static string $relationship = 'recipients';

    protected static ?string $title = 'Penerima Undangan';

    protected static ?string $recordTitleAttribute = 'name';

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->label('Nama Penerima')
                    ->required()
                    ->maxLength(255),

                TextInput::make('slug')
                    ->label('Slug (Opsional)')
                    ->helperText('Kosongkan untuk generate otomatis dari nama.')
                    ->maxLength(255),
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')
                    ->label('Nama')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('slug')
                    ->label('Slug')
                    ->searchable()
                    ->copyable(),

                TextColumn::make('link')
                    ->label('Link Unik')
                    ->state(fn($record): string => route('invitation.show', [
                        'slug' => $this->ownerRecord->slug,
                        'recipientSlug' => $record->slug,
                    ]))
                    ->copyable()
                    ->copyMessage('Link disalin')
                    ->wrap(),

                IconColumn::make('opened_at')
                    ->label('Dibuka')
                    ->boolean()
                    ->state(fn($record): bool => filled($record->opened_at)),

                TextColumn::make('open_count')
                    ->label('Jumlah Buka')
                    ->badge()
                    ->alignCenter()
                    ->sortable(),

                TextColumn::make('last_opened_at')
                    ->label('Terakhir Dibuka')
                    ->dateTime('d M Y H:i')
                    ->placeholder('-')
                    ->sortable(),
            ])
            ->defaultSort('created_at', 'desc')
            ->recordActions([
                EditAction::make(),
                DeleteAction::make(),
            ])
            ->headerActions([
                CreateAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
