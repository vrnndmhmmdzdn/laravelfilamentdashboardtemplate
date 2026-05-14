<?php

namespace Modules\Invitation\Filament\Resources;

use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Table;
use Filament\Support\Icons\Heroicon;
use Modules\Invitation\Models\Invitation;
use Modules\Invitation\Filament\Resources\InvitationResource\Pages;
use Modules\Invitation\Filament\Resources\InvitationResource\RelationManagers;
use Modules\Invitation\Filament\Resources\InvitationResource\Schemas\InvitationForm;
use Modules\Invitation\Filament\Resources\InvitationResource\Tables\InvitationsTable;
use BackedEnum;
use UnitEnum;

class InvitationResource extends Resource
{
    protected static ?string $model = Invitation::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::Heart;

    protected static string | UnitEnum | null $navigationGroup = 'Undangan Digital';

    protected static ?string $navigationLabel = 'Invitations';

    protected static ?int $navigationSort = 1;

    public static function form(Schema $schema): Schema
    {
        return InvitationForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return InvitationsTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            RelationManagers\GalleriesRelationManager::class,
            RelationManagers\RecipientsRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListInvitations::route('/'),
            'create' => Pages\CreateInvitation::route('/create'),
            'edit' => Pages\EditInvitation::route('/{record}/edit'),
        ];
    }
}
