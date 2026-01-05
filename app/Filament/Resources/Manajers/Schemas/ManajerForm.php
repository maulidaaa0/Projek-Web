<?php

namespace App\Filament\Resources\Manajers\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class ManajerForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('ID_MANAJER')
                    ->label('ID Manajer')
                    ->numeric()
                    ->required(),
                TextInput::make('NAMA')
                    ->label('Nama')
                    ->default(null),
                TextInput::make('JABATAN')
                    ->label('Jabatan')
                    ->default(null),
                TextInput::make('EMAIL')
                    ->label('Email')
                    ->default(null),
            ]);
    }
}
