<?php

namespace App\Filament\Resources\UserPositions\Pages;

use App\Filament\Resources\UserPositions\UserPositionResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditUserPosition extends EditRecord
{
    protected static string $resource = UserPositionResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
