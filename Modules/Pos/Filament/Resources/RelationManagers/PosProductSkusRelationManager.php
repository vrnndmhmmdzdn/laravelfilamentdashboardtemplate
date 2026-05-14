<?php

namespace Modules\Pos\Filament\Resources\RelationManagers;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\CreateAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Get;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Modules\Pos\Models\PosVariantOption;
use Modules\Pos\Models\PosVariantType;
use Illuminate\Validation\Rule;

class PosProductSkusRelationManager extends RelationManager
{
    protected static string $relationship = 'productSkus';

    protected static ?string $recordTitleAttribute = 'sku';

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('sku')
                    ->required()
                    ->maxLength(255)
                    ->rules([
                        fn ($livewire) => Rule::unique('pos_product_skus', 'sku')
                            ->ignore($livewire->mountedTableActionRecord ?? null)
                    ])
                    ->validationMessages([
                        'unique' => 'SKU sudah digunakan. Silakan gunakan SKU yang berbeda.',
                    ])
                    ->helperText('SKU harus unik untuk setiap produk. Contoh: PROD-001, SKU-ABC123')
                    ->placeholder('Masukkan SKU unik'),
                TextInput::make('price')
                    ->required()
                    ->numeric()
                    ->prefix('Rp'),
                Select::make('variant_type_1_id')
                    ->label('Variant Type 1')
                    ->options(function () {
                        return PosVariantType::where('pos_product_id', $this->ownerRecord->id)
                            ->orderBy('position')
                            ->pluck('name', 'id');
                    })
                    ->searchable()
                    ->nullable()
                    ->live()
                    ->afterStateUpdated(function (callable $set) {
                        $set('pos_variant_option_1_id', null);
                    }),
                Select::make('pos_variant_option_1_id')
                    ->label('Variant Option 1')
                    ->options(function ($get) {
                        $variantTypeId = $get('variant_type_1_id');
                        if (!$variantTypeId) {
                            return [];
                        }
                        return PosVariantOption::where('pos_variant_type_id', $variantTypeId)
                            ->where('pos_product_id', $this->ownerRecord->id)
                            ->orderBy('sort_order')
                            ->pluck('name', 'id');
                    })
                    ->searchable()
                    ->nullable()
                    ->visible(fn ($get) => filled($get('variant_type_1_id'))),
                Select::make('variant_type_2_id')
                    ->label('Variant Type 2')
                    ->options(function ($get) {
                        $excludeId = $get('variant_type_1_id');
                        return PosVariantType::where('pos_product_id', $this->ownerRecord->id)
                            ->when($excludeId, fn($query) => $query->where('id', '!=', $excludeId))
                            ->orderBy('position')
                            ->pluck('name', 'id');
                    })
                    ->searchable()
                    ->nullable()
                    ->live()
                    ->afterStateUpdated(function (callable $set) {
                        $set('pos_variant_option_2_id', null);
                    }),
                Select::make('pos_variant_option_2_id')
                    ->label('Variant Option 2')
                    ->options(function ($get) {
                        $variantTypeId = $get('variant_type_2_id');
                        if (!$variantTypeId) {
                            return [];
                        }
                        return PosVariantOption::where('pos_variant_type_id', $variantTypeId)
                            ->where('pos_product_id', $this->ownerRecord->id)
                            ->orderBy('sort_order')
                            ->pluck('name', 'id');
                    })
                    ->searchable()
                    ->nullable()
                    ->visible(fn ($get) => filled($get('variant_type_2_id'))),
                
                TextInput::make('stock')
                    ->required()
                    ->numeric()
                    ->default(0),
                Toggle::make('is_active')
                    ->required()
                    ->default(true),
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('sku')
            ->columns([
                TextColumn::make('sku')
                    ->searchable(),
                TextColumn::make('variantOption1.name')
                    ->label('Variant 1')
                    ->sortable(),
                TextColumn::make('variantOption2.name')
                    ->label('Variant 2')
                    ->sortable(),
                TextColumn::make('price')
                    ->money('IDR')
                    ->sortable(),
                TextColumn::make('stock')
                    ->numeric()
                    ->sortable(),
                IconColumn::make('is_active')
                    ->boolean(),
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
            ]);
    }
}