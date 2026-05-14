<?php

namespace Modules\TryoutOnline\Filament\Resources\TryoutPackages\RelationManagers;

use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\CreateAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class QuestionsRelationManager extends RelationManager
{
    protected static string $relationship = 'questions';

    protected static ?string $title = 'Soal-Soal';

    protected static ?string $modelLabel = 'Soal';

    protected static ?string $pluralModelLabel = 'Soal';

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Detail Soal')
                    ->schema([
                        Textarea::make('question_text')
                            ->label('Pertanyaan')
                            ->required()
                            ->rows(3)
                            ->columnSpanFull(),
                        Grid::make(3)
                            ->schema([
                                TextInput::make('order_number')
                                    ->label('Urutan')
                                    ->numeric()
                                    ->default(fn () => $this->getOwnerRecord()->questions()->count() + 1)
                                    ->required(),
                                TextInput::make('points')
                                    ->label('Poin')
                                    ->numeric()
                                    ->default(5)
                                    ->required(),
                            ]),
                    ]),
                Section::make('Pilihan Jawaban')
                    ->description('Tambahkan pilihan jawaban dan tandai satu sebagai jawaban yang benar')
                    ->schema([
                        Repeater::make('options')
                            ->relationship()
                            ->label('')
                            ->schema([
                                Grid::make(12)
                                    ->schema([
                                        TextInput::make('option_text')
                                            ->label('Teks Jawaban')
                                            ->required()
                                            ->columnSpan(8),
                                        Toggle::make('is_correct')
                                            ->label('Benar')
                                            ->inline(false)
                                            ->columnSpan(2),
                                    ]),
                            ])
                            ->defaultItems(2)
                            ->minItems(2)
                            ->maxItems(6)
                            ->reorderable()
                            ->reorderableWithDragAndDrop()
                            ->collapsible()
                            ->itemLabel(fn (array $state): ?string => $state['option_text'] ?? 'Pilihan Baru')
                            ->addActionLabel('Tambah Pilihan')
                            ->mutateRelationshipDataBeforeCreateUsing(function (array $data, $record): array {
                                $data['order_number'] = $data['order_number'] ?? ($record->options()->count() + 1);
                                return $data;
                            }),
                    ]),
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('question_text')
            ->defaultSort('order_number')
            ->reorderable('order_number')
            ->columns([
                TextColumn::make('order_number')
                    ->label('No')
                    ->sortable()
                    ->width(60),
                TextColumn::make('question_text')
                    ->label('Pertanyaan')
                    ->limit(80)
                    ->wrap()
                    ->searchable(),
                TextColumn::make('question_type')
                    ->label('Tipe')
                    ->badge()
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'multiple_choice' => 'Pilihan Ganda',
                        'true_false' => 'Benar/Salah',
                        default => $state,
                    })
                    ->color(fn (string $state): string => match ($state) {
                        'multiple_choice' => 'info',
                        'true_false' => 'warning',
                        default => 'gray',
                    }),
                TextColumn::make('options_count')
                    ->label('Opsi')
                    ->counts('options')
                    ->badge()
                    ->color('success'),
                TextColumn::make('points')
                    ->label('Poin')
                    ->badge()
                    ->color('primary'),
                IconColumn::make('has_correct_answer')
                    ->label('Jawaban Benar')
                    ->state(fn ($record) => $record->options()->where('is_correct', true)->exists())
                    ->boolean()
                    ->trueIcon('heroicon-o-check-circle')
                    ->falseIcon('heroicon-o-x-circle')
                    ->trueColor('success')
                    ->falseColor('danger'),
            ])
            ->filters([
            ])
            ->headerActions([
                CreateAction::make()
                    ->label('Tambah Soal')
                    ->modalHeading('Tambah Soal Baru')
                    ->modalWidth('4xl')
                    ->mutateFormDataUsing(function (array $data): array {
                        $data['question_type'] = 'multiple_choice';
                        return $data;
                    }),
            ])
            ->recordActions([
                EditAction::make()
                    ->modalHeading('Edit Soal')
                    ->modalWidth('4xl')
                    ->mutateFormDataUsing(function (array $data): array {
                        $data['question_type'] = $data['question_type'] ?? 'multiple_choice';
                        return $data;
                    }),
                Action::make('duplicate')
                    ->label('Duplikat')
                    ->icon('heroicon-o-document-duplicate')
                    ->color('gray')
                    ->action(function ($record) {
                        $newQuestion = $record->replicate(['options_count']);
                        $newQuestion->order_number = $this->getOwnerRecord()->questions()->count() + 1;
                        $newQuestion->save();

                        foreach ($record->options as $option) {
                            $newOption = $option->replicate();
                            $newOption->tryout_question_id = $newQuestion->id;
                            $newOption->save();
                        }
                    }),
                DeleteAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ])
            ->emptyStateHeading('Belum ada soal')
            ->emptyStateDescription('Tambahkan soal untuk paket try out ini')
            ->emptyStateIcon('heroicon-o-document-text');
    }
}
