<?php

namespace App\Filament\Resources\PermissionGroups\Schemas;

use Filament\Forms\Components;
use Filament\Schemas\Schema;
use App\Models\Tenant;

class PermissionGroupForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Components\Select::make('tenant_id')
                    ->options(Tenant::all()->pluck('name', 'id'))
                    ->required(),
                Components\TextInput::make('name')
                    ->required(),
                Components\TextInput::make('sort')
                    ->required()
                    ->default(0),
            ]);
    }
}
