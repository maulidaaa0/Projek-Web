<?php

namespace App\Filament\Resources\PengajuanCutis\Tables;

use App\Models\ChangeRequest;
use App\Models\Favorite;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Forms\Components\Textarea;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class PengajuanCutisTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('ID_PENGAJUAN')
                    ->label('ID')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('pegawai.NAMA')
                    ->label('Pegawai')
                    ->searchable(),
                TextColumn::make('jenisCuti.NAMA_JENIS')
                    ->label('Jenis Cuti')
                    ->searchable(),
                TextColumn::make('manajer.NAMA')
                    ->label('Manajer')
                    ->searchable(),
                TextColumn::make('TANGGAL_PENGAJUAN')
                    ->label('Diajukan')
                    ->date()
                    ->sortable(),
                TextColumn::make('TANGGAL_MULAI')
                    ->label('Mulai')
                    ->date()
                    ->sortable(),
                TextColumn::make('TANGGAL_SELESAI')
                    ->label('Selesai')
                    ->date()
                    ->sortable(),
                TextColumn::make('STATUS')
                    ->label('Status')
                    ->badge()
                    ->colors([
                        'warning' => 'pending',
                        'success' => 'disetujui',
                        'danger' => 'ditolak',
                    ])
                    ->searchable(),
            ])
            ->filters([
                //
            ])
            ->recordActions([
                ViewAction::make(),
                Action::make('approve')
                    ->label('Setujui')
                    ->icon('heroicon-o-check-circle')
                    ->color('success')
                    ->visible(fn ($record) => auth()->user()?->role === 'admin' && $record->STATUS === 'Pending')
                    ->requiresConfirmation()
                    ->action(function ($record) {
                        $record->update(['STATUS' => 'Disetujui']);
                    }),
                Action::make('reject')
                    ->label('Tolak')
                    ->icon('heroicon-o-x-circle')
                    ->color('danger')
                    ->visible(fn ($record) => auth()->user()?->role === 'admin' && $record->STATUS === 'Pending')
                    ->requiresConfirmation()
                    ->action(function ($record) {
                        $record->update(['STATUS' => 'Ditolak']);
                    }),
                EditAction::make()
                    ->visible(fn () => auth()->user()?->role === 'admin'),
                DeleteAction::make()
                    ->visible(fn () => auth()->user()?->role === 'admin'),
                Action::make('favorite')
                    ->label('Favoritkan')
                    ->visible(fn () => auth()->user()?->role === 'user')
                    ->action(function ($record) {
                        Favorite::updateOrCreate([
                            'user_id' => auth()->id(),
                            'table_name' => 'pengajuan_cuti',
                            'record_id' => $record->ID_PENGAJUAN,
                        ]);
                    })
                    ->requiresConfirmation(),
                Action::make('request_change')
                    ->label('Ajukan Perubahan')
                    ->visible(fn () => auth()->user()?->role === 'user')
                    ->form([
                        Textarea::make('catatan')
                            ->label('Catatan / usulan perubahan')
                            ->required(),
                    ])
                    ->action(function (array $data, $record) {
                        ChangeRequest::create([
                            'user_id' => auth()->id(),
                            'table_name' => 'pengajuan_cuti',
                            'record_id' => (string) $record->ID_PENGAJUAN,
                            'payload' => ['catatan' => $data['catatan']],
                            'status' => 'pending',
                        ]);
                    })
                    ->requiresConfirmation(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make()
                        ->visible(fn () => auth()->user()?->role === 'admin'),
                ]),
            ]);
    }
}
