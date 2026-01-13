<?php

namespace App\Filament\Resources\PermissionGroups;

use App\Filament\Resources\PermissionGroups\Pages\CreatePermissionGroup;
use App\Filament\Resources\PermissionGroups\Pages\EditPermissionGroup;
use App\Filament\Resources\PermissionGroups\Pages\ListPermissionGroups;
use App\Filament\Resources\PermissionGroups\Schemas\PermissionGroupForm;
use App\Filament\Resources\PermissionGroups\Tables\PermissionGroupsTable;
use App\Models\PermissionGroup;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class PermissionGroupResource extends Resource
{
    protected static ?string $model = PermissionGroup::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $recordTitleAttribute = 'PermissionGroup';

    protected static string|UnitEnum|null $navigationGroup = '系统管理';

    protected static ?string $navigationLabel = '权限组';

    public static function form(Schema $schema): Schema
    {
        return PermissionGroupForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return PermissionGroupsTable::configure($table);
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
            'index' => ListPermissionGroups::route('/'),
            'create' => CreatePermissionGroup::route('/create'),
            'edit' => EditPermissionGroup::route('/{record}/edit'),
        ];
    }
}
