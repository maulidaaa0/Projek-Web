<?php

namespace App\Filament\Resources\PengajuanCutis\Schemas;

use App\Models\JenisCuti;
use App\Models\Manajer;
use App\Models\Pegawai;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class PengajuanCutiForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('ID_PENGAJUAN')
                    ->label('ID Pengajuan')
                    ->numeric()
                    ->required(),
                Select::make('ID_PEGAWAI')
                    ->label('Pegawai')
                    ->options(fn () => Pegawai::query()->pluck('NAMA', 'ID_PEGAWAI'))
                    ->searchable()
                    ->preload()
                    ->native(false)
                    ->required(),
                Select::make('ID_JENIS_CUTI')
                    ->label('Jenis Cuti')
                    ->options(fn () => JenisCuti::query()->pluck('NAMA_JENIS', 'ID_JENIS_CUTI'))
                    ->searchable()
                    ->preload()
                    ->native(false)
                    ->required(),
                Select::make('ID_MANAJER')
                    ->label('Manajer')
                    ->options(fn () => Manajer::query()->pluck('NAMA', 'ID_MANAJER'))
                    ->searchable()
                    ->preload()
                    ->native(false),
                DatePicker::make('TANGGAL_PENGAJUAN')
                    ->label('Tanggal Pengajuan')
                    ->required(),
                DatePicker::make('TANGGAL_MULAI')
                    ->label('Tanggal Mulai')
                    ->required(),
                DatePicker::make('TANGGAL_SELESAI')
                    ->label('Tanggal Selesai')
                    ->required(),
                Select::make('STATUS')
                    ->label('Status')
                    ->options([
                        'pending' => 'Pending',
                        'disetujui' => 'Disetujui',
                        'ditolak' => 'Ditolak',
                    ])
                    ->default('pending')
                    ->required(),
            ]);
    }
}
