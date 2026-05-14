<?php

namespace Modules\MembershipGym\Filament\Resources;

use Modules\MembershipGym\Filament\Resources\Pages\CreateMember;
use Modules\MembershipGym\Filament\Resources\Pages\EditMember;
use Modules\MembershipGym\Filament\Resources\Pages\ListMembers;
use Modules\MembershipGym\Filament\Resources\Schemas\MemberForm;
use Modules\MembershipGym\Filament\Resources\Tables\MembersTable;
use Modules\MembershipGym\Models\Member;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use UnitEnum;

class MemberResource extends Resource
{
    protected static ?string $model = Member::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static string | UnitEnum | null $navigationGroup = 'Membership Gym';

    protected static ?string $navigationLabel = 'List Member';


    public static function form(Schema $schema): Schema
    {
        return MemberForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return MembersTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            RelationManagers\MemberAttendancesRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListMembers::route('/'),
            'create' => CreateMember::route('/create'),
            'edit' => EditMember::route('/{record}/edit'),
        ];
    }

    public static function getRecordRouteBindingEloquentQuery(): Builder
    {
        return parent::getRecordRouteBindingEloquentQuery()
            ->withoutGlobalScopes([
                SoftDeletingScope::class,
            ]);
    }
}
