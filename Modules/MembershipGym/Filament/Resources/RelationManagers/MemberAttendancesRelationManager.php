<?php

namespace Modules\MembershipGym\Filament\Resources\RelationManagers;

use Filament\Actions\AssociateAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\CreateAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\DissociateAction;
use Filament\Actions\DissociateBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\DateTimePicker;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Modules\MembershipGym\Models\MemberAttendance;

class MemberAttendancesRelationManager extends RelationManager
{
    protected static string $relationship = 'attendances';

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                DateTimePicker::make('attended_at')
                    ->label('Tanggal & Waktu Kehadiran')
                    ->required()
                    ->default(now())
                    ->rules([
                        function () {
                            return function (string $attribute, $value, \Closure $fail) {
                                $member = $this->getOwnerRecord();
                                $currentAttendanceCount = MemberAttendance::where('member_id', $member->id)->count();
                                
                                if ($currentAttendanceCount >= $member->total_meetings) {
                                    $fail("Member {$member->name} telah mencapai batas maksimal kehadiran ({$member->total_meetings} pertemuan)");
                                }
                            };
                        }
                    ]),
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('attended_at')
            ->columns([
                TextColumn::make('attended_at')
                    ->label('Tanggal & Waktu')
                    ->dateTime('d M Y H:i')
                    ->sortable()
                    ->searchable(),
                TextColumn::make('attended_at')
                    ->label('Hari')
                    ->formatStateUsing(fn ($state) => $state->format('l d M Y H:i'))
                    ->badge()
                    ->color('primary'),
            ])
            ->filters([
                //
            ])
            ->headerActions([
                CreateAction::make()
                    ->mutateFormDataUsing(function (array $data): array {
                        $member = $this->getOwnerRecord();
                        $currentAttendanceCount = MemberAttendance::where('member_id', $member->id)->count();
                        
                        if ($currentAttendanceCount >= $member->total_meetings) {
                            throw new \Exception("Member {$member->name} telah mencapai batas maksimal kehadiran ({$member->total_meetings} pertemuan)");
                        }
                        
                        return $data;
                    }),
            ])
            ->recordActions([
                EditAction::make(),
                DeleteAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
