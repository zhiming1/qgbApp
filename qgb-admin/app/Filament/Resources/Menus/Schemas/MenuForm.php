<?php

namespace App\Filament\Resources\Menus\Schemas;

use Filament\Schemas\Schema;
use Filament\Forms\Components as FormComponents;
use Filament\Schemas\Components\Utilities;
use App\Models\Menu;
use App\Models\Permission;
use App\Models\Tenant;

class MenuForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                FormComponents\Select::make('tenant_id')
                    ->label('租户')
                    ->options(
                        fn() => Tenant::query()
                            ->orderBy('name')
                            ->pluck('name', 'id')
                            ->toArray()
                    )
                    ->required()
                    ->reactive()
                    ->afterStateUpdated(function (Utilities\Set $set) {
                        // 租户切换：清空联动字段
                        $set('parent_id', null);
                        $set('permission_id', null);
                    }),
                FormComponents\Select::make('parent_id')
                    ->label('父菜单')
                    ->nullable()
                    ->options(
                        fn(Utilities\Get $get) =>
                        blank($get('tenant_id'))
                            ? []
                            : Menu::query()
                            ->where('tenant_id', $get('tenant_id'))
                            ->orderBy('sort')
                            ->pluck('title', 'id')
                            ->toArray()
                    )
                    ->disabled(fn(Utilities\Get $get) => blank($get('tenant_id')))
                    ->reactive(),
                FormComponents\Select::make('permission_id')
                    ->label('绑定权限点（可选）')
                    ->nullable()
                    ->options(
                        fn(Utilities\Get $get) =>
                        blank($get('tenant_id'))
                            ? []
                            : Permission::query()
                            ->where('tenant_id', $get('tenant_id'))
                            // 建议只给“可做菜单门槛”的权限类型
                            ->whereIn('type', ['menu', 'page', 'resource'])
                            ->orderBy('name')
                            ->get()
                            ->mapWithKeys(fn($p) => [
                                $p->id => "{$p->name}" . ($p->display_name ? "（{$p->display_name}）" : ''),
                            ])
                            ->toArray()
                    )
                    ->helperText('不选：该菜单对登录用户默认可见；选了：用户必须拥有该权限才显示/可访问')
                    ->disabled(fn(Utilities\Get $get) => blank($get('tenant_id')))
                    ->reactive(),
                FormComponents\TextInput::make('title')
                    ->label('菜单名称')
                    ->required(),
                FormComponents\TextInput::make('icon')
                    ->label('图标')
                    ->required(),
                FormComponents\TextInput::make('path')
                    ->label('路径')
                    ->required(),
                FormComponents\TextInput::make('component')
                    ->label('组件路径')
                    ->required(),
                FormComponents\TextInput::make('sort')
                    ->label('排序')
                    ->numeric()
                    ->required(),
                FormComponents\Radio::make('visible')
                    ->label('可见性')
                    ->options([
                        '隐藏',
                        '可见',
                    ])
                    ->required(),
            ]);
    }
}
