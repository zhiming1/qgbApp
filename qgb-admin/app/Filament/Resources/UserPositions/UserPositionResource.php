<?php

namespace App\Filament\Resources\UserPositions;

use App\Filament\Resources\UserPositions\Pages\CreateUserPosition;
use App\Filament\Resources\UserPositions\Pages\EditUserPosition;
use App\Filament\Resources\UserPositions\Pages\ListUserPositions;
use App\Filament\Resources\UserPositions\Schemas\UserPositionForm;
use App\Filament\Resources\UserPositions\Tables\UserPositionsTable;
use App\Models\UserPosition;
use BackedEnum;
use UnitEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class UserPositionResource extends Resource
{
    protected static ?string $model = UserPosition::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $recordTitleAttribute = 'UserPosition';

    protected static UnitEnum|string|null $navigationGroup = '系统管理';

    protected static ?string $pluralModelLabel = '用户职位管理';

    public static function form(Schema $schema): Schema
    {
        return UserPositionForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return UserPositionsTable::configure($table);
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
            'index' => ListUserPositions::route('/'),
            'create' => CreateUserPosition::route('/create'),
            'edit' => EditUserPosition::route('/{record}/edit'),
        ];
    }
}
