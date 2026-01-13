<?php

namespace App\Filament\Resources\RoleGroups\Schemas;

use Filament\Forms\Components;
use Filament\Schemas\Schema;
use App\Models\Tenant;

class RoleGroupForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Components\Select::make('tenant_id')
                    ->label('租户')
                    ->options(Tenant::all()->pluck('name', 'id')),
                Components\TextInput::make('name')
                    ->required(),
                Components\TextInput::make('label')
                    ->required(),
                Components\Select::make('level')
                    ->label('角色等级')
                    ->options([
                        1 => '管理员',
                        2 => '租户管理员',
                        3 => '普通用户',
                    ])
                    ->required(),
                Components\TextInput::make('sort')
                    ->required()
                    ->numeric()
                    ->default(0),
            ]);
    }
}
