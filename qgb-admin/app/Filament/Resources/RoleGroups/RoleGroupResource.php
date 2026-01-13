<?php

namespace App\Filament\Resources\RoleGroups;

use App\Filament\Resources\RoleGroups\Pages\CreateRoleGroup;
use App\Filament\Resources\RoleGroups\Pages\EditRoleGroup;
use App\Filament\Resources\RoleGroups\Pages\ListRoleGroups;
use App\Filament\Resources\RoleGroups\Schemas\RoleGroupForm;
use App\Filament\Resources\RoleGroups\Tables\RoleGroupsTable;
use App\Models\RoleGroup;
use BackedEnum;
use UnitEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class RoleGroupResource extends Resource
{
    protected static ?string $model = RoleGroup::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $recordTitleAttribute = 'RoleGroup';

    protected static UnitEnum|string|null $navigationGroup = '系统管理';

    protected static ?string $navigationLabel = '角色组管理';

    public static function form(Schema $schema): Schema
    {
        return RoleGroupForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return RoleGroupsTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListRoleGroups::route('/'),
            'create' => CreateRoleGroup::route('/create'),
            'edit' => EditRoleGroup::route('/{record}/edit'),
        ];
    }
}
