<?php

namespace App\Filament\Resources\Pegawais\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class PegawaiForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('ID_PEGAWAI')
                    ->label('ID Pegawai')
                    ->numeric()
                    ->required(),
                TextInput::make('NAMA')
                    ->label('Nama')
                    ->default(null),
                TextInput::make('EMAIL')
                    ->label('Email')
                    ->default(null),
                DatePicker::make('TANGGAL_LAHIR'),
            ]);
    }
}
