<?php

namespace App\Filament\Resources\Permissions\Tables;

use App\Models\Permission;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Table;
use Filament\Tables\Columns;



class PermissionsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                Columns\TextColumn::make('name')
                    ->label('权限名称')
                    ->searchable(),
                Columns\TextColumn::make('display_name')
                    ->label('显示名称')
                    ->searchable(),
                Columns\TextColumn::make('type')
                    ->label('类型')
                    ->searchable(),
                Columns\TextColumn::make('route')
                    ->label('路由')
                    ->searchable(),
                Columns\TextColumn::make('method')
                    ->label('方法')
                    ->searchable(),
                Columns\IconColumn::make('status')
                    ->label('状态')
                    ->boolean()
                    ->alignCenter()
                    ->action(fn (Permission $record) => $record->update(['status' => !$record->status]))
                    ->tooltip(fn (Permission $record) => $record->status ? '启用' : '禁用'),
                Columns\TextColumn::make('sort')
                    ->label('排序')
                    ->searchable(),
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
