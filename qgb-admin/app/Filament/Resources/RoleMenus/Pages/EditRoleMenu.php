<?php

namespace App\Filament\Resources\RoleMenus\Pages;

use App\Filament\Resources\RoleMenus\RoleMenuResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditRoleMenu extends EditRecord
{
    protected static string $resource = RoleMenuResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
