<?php

namespace App\Filament\Resources\RoleMenus;

use App\Filament\Resources\RoleMenus\Pages\CreateRoleMenu;
use App\Filament\Resources\RoleMenus\Pages\EditRoleMenu;
use App\Filament\Resources\RoleMenus\Pages\ListRoleMenus;
use App\Filament\Resources\RoleMenus\Schemas\RoleMenuForm;
use App\Filament\Resources\RoleMenus\Tables\RoleMenusTable;
use App\Models\RoleMenu;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class RoleMenuResource extends Resource
{
    protected static ?string $model = RoleMenu::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $recordTitleAttribute = 'RoleMenu';

    protected static UnitEnum|string|null $navigationGroup = '系统管理';

    protected static ?string $navigationLabel = '角色菜单管理';


    public static function form(Schema $schema): Schema
    {
        return RoleMenuForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return RoleMenusTable::configure($table);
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
            'index' => ListRoleMenus::route('/'),
            'create' => CreateRoleMenu::route('/create'),
            'edit' => EditRoleMenu::route('/{record}/edit'),
        ];
    }
}
