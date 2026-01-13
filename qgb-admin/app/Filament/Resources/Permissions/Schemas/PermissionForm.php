<?php

namespace App\Filament\Resources\Permissions\Schemas;

use Filament\Schemas\Schema;
use App\Models\Tenant;
use Filament\Forms\Components;
use App\Models\PermissionGroup;
use App\Models\Permission;
use Filament\Schemas\Components\Utilities\Set;

class PermissionForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Components\Select::make('tenant_id')
                    ->options(Tenant::all()->pluck('name', 'id'))
                    ->reactive()
                    ->afterStateUpdated(function (Set $set) {
                        $set('group_id', null);
                    })
                    ->required(),
                Components\Select::make('group_id')
                    ->options(PermissionGroup::all()->pluck('name', 'id'))
                    ->required(),
                Components\Select::make('parent_id')
                    ->options(Permission::all()->pluck('display_name', 'id'))
                    ->reactive()
                    ->afterStateUpdated(function (Set $set) {
                        $set('type', null);
                    }),
                Components\TextInput::make('name')
                    ->required(),
                Components\TextInput::make('display_name')
                    ->required(),
                Components\Select::make('type')
                    ->options([
                        'menu' => '菜单',
                        'page' => '页面',
                        'action' => '操作',
                        'api' => 'API',
                        'resource' => '资源'
                    ])
                    ->required(),
                Components\TextInput::make('route')
                    ->required(),
                Components\Select::make('method')
                    ->options([
                        'GET' => 'GET',
                        'POST' => 'POST',
                        'PUT' => 'PUT',
                        'DELETE' => 'DELETE',
                        'PATCH' => 'PATCH',
                        'OPTIONS' => 'OPTIONS',
                        'HEAD' => 'HEAD',
                    ])
                    ->required(),
                Components\Radio::make('status')
                    ->options([
                        '0' => '启用',
                        '1' => '禁用'
                    ])
                    ->required(),
                Components\TextInput::make('sort')
                    ->required()
                    ->numeric()
                    ->default(0),
            ]);
    }
}
