<?php

namespace App\Filament\Resources\Roles\Schemas;

use Filament\Schemas\Schema;
use Filament\Forms\Components;
use App\Models\Tenant;
use App\Models\RoleGroup;

class RoleForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Components\Select::make('tenant_id')
                    ->label('租户')
                    ->options(Tenant::all()->pluck('name', 'id')),
                Components\Select::make('group_id')
                    ->label('角色组')
                    ->options(RoleGroup::all()->pluck('name', 'id')),
                Components\TextInput::make('name')
                    ->label('角色名称')
                    ->required()
                    ->maxLength(64),
                Components\Select::make('label')
                    ->label('角色标签')
                    ->options([
                        'system' => '系统管理员',
                        'tenant_super' => '租户超级管理员',
                        'normal' => '普通员工',
                    ]),
                Components\Select::make('data_scope')
                    ->label('数据范围')
                    ->options([
                        'all' => '所有数据',
                        'self' => '仅本人数据',
                        'custom' => '自定义数据范围',
                        'tenant' => '仅当前租户数据',
                        'tenant_children' => '仅当前租户及子租户数据',
                    ]),
                Components\Radio::make('status')
                    ->label('状态')
                    ->options([
                        '1' => '启用',
                        '0' => '停用',
                    ]),
            ]);
    }
}
