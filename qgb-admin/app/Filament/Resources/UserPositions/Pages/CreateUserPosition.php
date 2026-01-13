<?php

namespace App\Filament\Resources\UserPositions\Pages;

use App\Filament\Resources\UserPositions\UserPositionResource;
use Filament\Resources\Pages\CreateRecord;

class CreateUserPosition extends CreateRecord
{
    protected static string $resource = UserPositionResource::class;
}
