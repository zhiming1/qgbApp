<?php

namespace App\Filament\Resources\UserRoles\Schemas;

use Filament\Schemas\Schema;
use Filament\Forms\Components;
use Filament\Schemas\Components\Utilities;

class UserRoleForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Components\Select::make('tenant_id')
                    ->label('租户')
                    ->required()
                    ->relationship('tenant', 'name')
                    ->reactive()
                    ->afterStateUpdated(function (Utilities\Set $set) {
                        // 租户切换：清空联动字段
                        $set('user_id', null);
                        $set('role_id', null);
                    }),
                Components\Select::make('user_id')
                    ->label('用户')
                    ->required()
                    ->relationship('user', 'name'),
                Components\Select::make('role_id')
                    ->label('角色')
                    ->required()
                    ->relationship('role', 'name'),
            ]);
    }
}
