<?php

namespace App\Filament\Resources\Menus\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Table;
use Filament\Tables\Columns;
use App\Models\Menu;

class MenusTable
{
    /**
     *  'tenant_id',
            'parent_id',
            'permission_id',
            'title',
            'icon',
            'path',
            'component',
            'sort',
            'visible',
     *
     * @param Table $table
     * @return Table
     */
    public static function configure(Table $table): Table
    {
        return $table   
            ->columns([
                Columns\TextColumn::make('tenant.name')
                    ->label('租户')
                    ->searchable()
                    ->sortable(),
                Columns\TextColumn::make('parent.title')
                    ->label('父菜单')
                    ->searchable()
                    ->sortable(),
                Columns\TextColumn::make('permission.name')
                    ->label('权限')
                    ->searchable()
                    ->sortable(),
                Columns\TextColumn::make('title')
                    ->label('菜单名称')
                    ->searchable()
                    ->sortable(),
                Columns\IconColumn::make('icon')
                    ->label('图标'),
                Columns\TextColumn::make('path')
                    ->label('路径')
                    ->searchable()
                    ->sortable(),
                Columns\TextColumn::make('component')
                    ->label('组件')
                    ->searchable()
                    ->sortable(),
                Columns\TextColumn::make('sort')
                    ->label('排序')
                    ->searchable()
                    ->sortable(),
                Columns\IconColumn::make('visible')
                    ->label('可见')
                    ->boolean()
                    ->alignCenter()
                    ->action(fn (Menu $record) => $record->update(['visible' => !$record->visible]))
                    ->tooltip(fn (Menu $record) => $record->visible ? '可见' : '不可见'),
                Columns\TextColumn::make('created_at')
                    ->label('创建时间')
                    ->dateTime('Y-m-d H:i:s')
                    ->searchable(),
                Columns\TextColumn::make('updated_at')
                    ->label('更新时间')
                    ->dateTime('Y-m-d H:i:s')
                    ->searchable(),
            ])
            ->filters([
                //
            ])
            ->recordActions([
                ViewAction::make(),
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
