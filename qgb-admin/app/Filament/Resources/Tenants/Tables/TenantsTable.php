<?php

namespace App\Filament\Resources\Tenants\Tables;

use App\Models\Tenant;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Console\Migrations\StatusCommand;

class TenantsTable
{
    /*
     *  数据表
     * 
     *  'name' => '默认租户',
     *  'code' => 'default',
     *  'domain' => 'default.example.com',
     *  'contact_name' => '默认联系人',
     *  'contact_email' => 'contact@qgb.com',
     *  'contact_mobile' => '18800000000',
     *  'address' => '默认地址',
     *  'logo' => 'default-logo.png',
     *  'database' => 'default_db',
     *  'status' => 1,
     *  'database_host' => 'localhost',
     *  'database_port' => '3306',
     *  'database_username' => 'root',
     *  'database_password' => 'password',
     */
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\ImageColumn::make('logo')
                    ->label('logo')
                    ->disk('public'),
                Tables\Columns\TextColumn::make('name')
                    ->label('名称')
                    ->searchable(),
                Tables\Columns\TextColumn::make('code')
                    ->label('代码')
                    ->searchable(),
                Tables\Columns\TextColumn::make('contact_name')
                    ->label('联系人')
                    ->searchable(),
                Tables\Columns\TextColumn::make('contact_email')
                    ->label('联系邮箱')
                    ->searchable(),
                Tables\Columns\TextColumn::make('contact_mobile')
                    ->label('联系手机号')
                    ->searchable(),
                Tables\Columns\IconColumn::make('status')
                    ->label('状态')
                    ->boolean()
                    ->alignCenter()
                    ->action(fn (Tenant $record) => $record->update(['status' => !$record->status]))
                    ->tooltip(fn (bool $state): string => $state ? '已启用' : '已禁用'),
                Tables\Columns\TextColumn::make('domain')
                    ->label('域名')
                    ->searchable(),
                Tables\Columns\TextColumn::make('created_at')
                    ->label('创建时间')
                    ->dateTime('Y-m-d H:i:s'),
                Tables\Columns\TextColumn::make('updated_at')
                    ->label('更新时间')
                    ->dateTime('Y-m-d H:i:s'),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('status')
                    ->label('状态')
                    ->attribute('status')
                    ->options([
                        true => '已启用',
                        false => '已禁用',
                    ]),
                Tables\Filters\SelectFilter::make('name')
                    ->label('名称')
                    ->searchable(),
                Tables\Filters\SelectFilter::make('code')
                    ->label('代码')
                    ->searchable(),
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
