<?php

namespace App\Filament\Resources\Manajers\Pages;

use App\Filament\Resources\Manajers\ManajerResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListManajers extends ListRecords
{
    protected static string $resource = ManajerResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()
                ->visible(fn () => auth()->user()?->role === 'admin'),
        ];
    }
}
