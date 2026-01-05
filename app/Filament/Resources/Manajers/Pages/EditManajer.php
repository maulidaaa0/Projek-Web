<?php

namespace App\Filament\Resources\Manajers\Pages;

use App\Filament\Resources\Manajers\ManajerResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditManajer extends EditRecord
{
    protected static string $resource = ManajerResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
