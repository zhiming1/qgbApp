<?php

namespace App\Filament\Resources\UserPositions\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class UserPositionForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('user_id')
                    ->required()
                    ->numeric(),
                TextInput::make('position_id')
                    ->required()
                    ->numeric(),
            ]);
    }
}
