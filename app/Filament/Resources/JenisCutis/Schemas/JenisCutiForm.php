<?php

namespace App\Filament\Resources\JenisCutis\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;

class JenisCutiForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('ID_JENIS_CUTI')
                    ->label('ID Jenis Cuti')
                    ->numeric()
                    ->required(),
                TextInput::make('NAMA_JENIS')
                    ->label('Nama Jenis')
                    ->maxLength(50)
                    ->default(null),
                TextInput::make('JUMLAH_HARI_MAKSIMAL')
                    ->label('Jumlah Hari Maksimal')
                    ->numeric()
                    ->default(null),
                Textarea::make('DESKRIPSI')
                    ->label('Deskripsi')
                    ->default(null)
                    ->columnSpanFull(),
            ]);
    }
}
