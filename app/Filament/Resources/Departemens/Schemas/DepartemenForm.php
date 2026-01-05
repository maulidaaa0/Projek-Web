<?php

namespace App\Filament\Resources\Departemens\Schemas;

use App\Models\Manajer;
use App\Models\Pegawai;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class DepartemenForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('ID_DEPARTEMEN')
                    ->label('ID Departemen')
                    ->numeric()
                    ->required(),
                TextInput::make('NAMA_DEPARTEMEN')
                    ->label('Nama Departemen')
                    ->maxLength(30)
                    ->required(),
                TextInput::make('LOKASI')
                    ->label('Lokasi')
                    ->maxLength(50),
                Select::make('ID_PEGAWAI')
                    ->label('Pegawai')
                    ->options(fn () => Pegawai::query()->pluck('NAMA', 'ID_PEGAWAI'))
                    ->searchable()
                    ->preload()
                    ->native(false),
                Select::make('ID_MANAJER')
                    ->label('Manajer')
                    ->options(fn () => Manajer::query()->pluck('NAMA', 'ID_MANAJER'))
                    ->searchable()
                    ->preload()
                    ->native(false),
            ]);
    }
}
