<?php

namespace App\Filament\Resources\Departments\Schemas;

use Filament\Schemas\Components;
use Filament\Schemas\Components\Utilities;
use Filament\Schemas\Schema;
use Filament\Forms\Components as FormsComponents;
use App\Models\Tenant;
use App\Models\Department;

class DepartmentForm
{

    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                FormsComponents\Select::make('tenant_id')
                    ->label('租户')
                    ->required()
                    ->options(Tenant::all()->pluck('name', 'id'))
                    ->searchable()
                    ->reactive()
                    ->afterStateUpdated(function (Utilities\Set $set) {
                        // 切换租户时，清空/重置其他字段

                        // 清空父部门
                        $set('parent_id', null);

                        // 清空名称
                        $set('name', null);

                        // 重置编码（看你想恢复到什么状态）
                        // 如果你创建页默认就是 10010，就手动重设：
                        $set('code', '10010');   // 或者用 null，让它走后端逻辑

                        // 重置排序
                        $set('sort', null);
                    }),
                FormsComponents\Select::make('parent_id')
                    ->label('父部门')
                    ->options(function (callable $get) {
                        $tenant_id = $get('tenant_id');
                        return Department::where('tenant_id', $tenant_id)->pluck('name', 'id');
                    })
                    ->searchable()
                    ->preload()
                    ->reactive()
                    ->afterStateUpdated(function (Utilities\Set $set, $state) {
                        if (blank($state)) {
                            return;
                        }
                        $department = Department::find($state);
                        $code = $department->code;
                        $lastChild = Department::where('parent_id', $state)->orderBy('code', 'desc')->first();
                        if (blank($lastChild)) {
                            $newcode = $code . '01';
                            $set('code',  $newcode);
                            return;
                        } else {
                            $newcode = 1 + $lastChild->code;
                            $set('code',  $newcode);
                        }
                    }),
                FormsComponents\TextInput::make('name')
                    ->label('部门名称')
                    ->required()
                    ->maxLength(255),
                FormsComponents\TextInput::make('code')
                    ->label('部门编码')
                    ->required()
                    ->disabled()
                    ->default('10010')
                    ->maxLength(255)
                    ->helperText('默认会自动生成'),
                FormsComponents\TextInput::make('sort')
                    ->label('排序')
                    ->required()
                    ->numeric(),
            ]);
    }
}
