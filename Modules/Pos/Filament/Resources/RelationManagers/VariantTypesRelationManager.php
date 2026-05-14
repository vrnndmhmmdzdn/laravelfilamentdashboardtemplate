<?php

namespace Modules\Pos\Filament\Resources\RelationManagers;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\CreateAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\TextInput;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Validation\Rule;

class VariantTypesRelationManager extends RelationManager
{
    protected static string $relationship = 'variantTypes';

    protected static ?string $recordTitleAttribute = 'name';

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->required()
                    ->maxLength(255),
                TextInput::make('position')
                    ->required()
                    ->numeric()
                    ->default(1)
                    ->minValue(1)
                    ->rules([
                        fn ($livewire) => Rule::unique('pos_variant_types', 'position')
                            ->where('pos_product_id', $livewire->ownerRecord->id)
                            ->ignore($livewire->mountedTableActionRecord ?? null)
                    ])
                    ->validationMessages([
                        'unique' => 'Posisi sudah digunakan untuk produk ini. Silakan gunakan posisi yang berbeda.',
                    ])
                    ->helperText('Posisi harus unik untuk setiap produk. Posisi menentukan urutan variant type.'),
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('name')
            ->columns([
                TextColumn::make('name')
                    ->searchable(),
                TextColumn::make('position')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('variantOptions_count')
                    ->counts('variantOptions')
                    ->label('Options Count'),
                TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                //
            ])
            ->headerActions([
                CreateAction::make(),
            ])
            ->recordActions([
                EditAction::make(),
                DeleteAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ])
            ->defaultSort('position');
    }
}