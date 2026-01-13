<?php

namespace App\Filament\Resources\RoleMenus\Pages;

use App\Filament\Resources\RoleMenus\RoleMenuResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListRoleMenus extends ListRecords
{
    protected static string $resource = RoleMenuResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
