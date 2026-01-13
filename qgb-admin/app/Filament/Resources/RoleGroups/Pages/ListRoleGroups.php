<?php

namespace App\Filament\Resources\RoleGroups\Pages;

use App\Filament\Resources\RoleGroups\RoleGroupResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListRoleGroups extends ListRecords
{
    protected static string $resource = RoleGroupResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
