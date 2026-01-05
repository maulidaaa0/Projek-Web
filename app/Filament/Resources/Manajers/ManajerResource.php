<?php

namespace App\Filament\Resources\Manajers;

use App\Filament\Resources\Manajers\Pages\CreateManajer;
use App\Filament\Resources\Manajers\Pages\EditManajer;
use App\Filament\Resources\Manajers\Pages\ListManajers;
use App\Filament\Resources\Manajers\Schemas\ManajerForm;
use App\Filament\Resources\Manajers\Tables\ManajersTable;
use App\Models\Manajer;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class ManajerResource extends Resource
{
    protected static ?string $model = Manajer::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $recordTitleAttribute = 'NAMA';

    public static function form(Schema $schema): Schema
    {
        return ManajerForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return ManajersTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function canViewAny(): bool
    {
        return auth()->check();
    }

    public static function canCreate(): bool
    {
        return auth()->user()?->role === 'admin';
    }

    public static function canEdit($record): bool
    {
        return auth()->user()?->role === 'admin';
    }

    public static function canDelete($record): bool
    {
        return auth()->user()?->role === 'admin';
    }

    public static function canDeleteAny(): bool
    {
        return auth()->user()?->role === 'admin';
    }

    public static function getPages(): array
    {
        return [
            'index' => ListManajers::route('/'),
            'create' => CreateManajer::route('/create'),
            'edit' => EditManajer::route('/{record}/edit'),
        ];
    }
}
