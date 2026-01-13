<?php

namespace App\Filament\Resources\Users\Tables;

use App\Models\User;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns;
use Filament\Tables\Table;

class UsersTable
{
    /**
     * 'tenant_id',
        'department_id',
        'username',
        'mobile',
        'password',
        'user_type',
        'nickname',
        'email',
        'status',
        'is_super',
     *
     * @param Table $table
     * @return Table
     */
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                Columns\TextColumn::make('tenant.name')
                    ->label('租户名称'),
                Columns\TextColumn::make('department.name')
                    ->label('部门名称'),
                Columns\TextColumn::make('name')
                    ->label('用户名'),
                Columns\TextColumn::make('mobile')
                    ->label('手机号'),
                Columns\TextColumn::make('user_type')
                    ->label('用户类型'),
                Columns\TextColumn::make('nickname')
                    ->label('昵称'),
                Columns\TextColumn::make('email')
                    ->label('邮箱'),
                Columns\IconColumn::make('status')
                    ->label('状态')
                    ->boolean()
                    ->alignCenter()
                    ->action(fn (User $record) => $record->update(['status' => !$record->status]))
                    ->tooltip(fn (User $record) => $record->status ? '启用' : '禁用'),
                Columns\IconColumn::make('is_super')
                    ->label('是否超管')
                    ->boolean(),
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
