<?php

namespace App\Filament\Resources\Departemens\Tables;

use App\Models\ChangeRequest;
use App\Models\Favorite;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Forms\Components\Textarea;

class DepartemensTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('ID_DEPARTEMEN')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('ID_PEGAWAI')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('ID_MANAJER')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('NAMA_DEPARTEMEN')
                    ->searchable(),
                TextColumn::make('LOKASI')
                    ->searchable(),
            ])
            ->filters([
                //
            ])
            ->recordActions([
                ViewAction::make(),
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
                            'table_name' => 'departemen',
                            'record_id' => $record->ID_DEPARTEMEN,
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
                            'table_name' => 'departemen',
                            'record_id' => (string) $record->ID_DEPARTEMEN,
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
