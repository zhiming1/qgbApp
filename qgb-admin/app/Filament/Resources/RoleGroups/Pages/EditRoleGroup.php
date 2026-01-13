<?php

namespace App\Filament\Resources\RoleGroups\Pages;

use App\Filament\Resources\RoleGroups\RoleGroupResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditRoleGroup extends EditRecord
{
    protected static string $resource = RoleGroupResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
