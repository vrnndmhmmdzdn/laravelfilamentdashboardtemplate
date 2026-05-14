<?php

namespace Modules\Invitation\Filament\Resources\InvitationResource\Widgets;

use Filament\Tables;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget as BaseWidget;
use Modules\Invitation\Models\Invitation;
use Modules\Invitation\Models\InvitationGuest;

class InvitationGuestsList extends BaseWidget
{
    public ?Invitation $record = null;

    protected int|string|array $columnSpan = 'full';

    public function table(Table $table): Table
    {
        if (!$this->record) {
            return $table->query(InvitationGuest::query()->whereNull('id'));
        }

        return $table
            ->query(
                InvitationGuest::query()->where('invitation_id', $this->record->id)
            )
            ->columns([
                Tables\Columns\TextColumn::make('name')
                    ->label('Nama')
                    ->searchable(),

                Tables\Columns\TextColumn::make('phone')
                    ->label('Telepon')
                    ->searchable(),

                Tables\Columns\TextColumn::make('number_of_guests')
                    ->label('Jumlah Tamu')
                    ->alignCenter(),

                Tables\Columns\TextColumn::make('rsvp_status')
                    ->label('Status RSVP')
                    ->badge()
                    ->formatStateUsing(fn(string $state): string => config('invitation.rsvp_status')[$state] ?? $state)
                    ->color(fn(string $state): string => match ($state) {
                        'attending' => 'success',
                        'not_attending' => 'danger',
                        'maybe' => 'warning',
                        default => 'gray',
                    }),

                Tables\Columns\TextColumn::make('message')
                    ->label('Pesan')
                    ->limit(30)
                    ->toggleable(),

                Tables\Columns\ToggleColumn::make('is_published')
                    ->label('Publik')
                    ->onColor('success')
                    ->offColor('gray'),

                Tables\Columns\TextColumn::make('rsvp_at')
                    ->label('Waktu RSVP')
                    ->dateTime('d M Y H:i')
                    ->sortable(),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('rsvp_status')
                    ->label('Status')
                    ->options(config('invitation.rsvp_status')),

                Tables\Filters\TernaryFilter::make('is_published')
                    ->label('Publik')
                    ->placeholder('Semua')
                    ->trueLabel('Ditampilkan')
                    ->falseLabel('Disembunyikan'),
            ])
            ->defaultSort('created_at', 'desc');
    }
}
