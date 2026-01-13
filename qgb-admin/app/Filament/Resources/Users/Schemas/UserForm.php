<?php

namespace App\Filament\Resources\Users\Schemas;

use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components;
use Filament\Schemas\Schema;
use App\Models\Department;
use App\Models\Tenant;
use Filament\Schemas\Components\Utilities;

class UserForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Components\Select::make('tenant_id')
                    ->options(Tenant::pluck('name', 'id'))
                    ->reactive()
                    ->afterStateUpdated(function (Utilities\Set $set) {
                        $set('department_id', null);
                    })
                    ->required(),
                Components\Select::make('department_id')
                    ->options(function (Utilities\Get $get) {
                        return Department::where('tenant_id', $get('tenant_id'))->pluck('name', 'id');
                    })
                    ->required(),
                Components\TextInput::make('name')
                    ->required(),
                Components\TextInput::make('mobile')
                    ->required(),
                Components\TextInput::make('password')
                    ->password()
                    ->required(),
                Components\TextInput::make('user_type')
                    ->required(),
                Components\TextInput::make('nickname')
                    ->required(),
                Components\TextInput::make('email')
                    ->email()
                    ->required(),
                Components\Radio::make('status')
                    ->options([
                        '禁用',
                        '启用',
                    ])
                    ->required(),
                Components\Checkbox::make('is_super')
                    ->required(),
            ]);
    }
}
