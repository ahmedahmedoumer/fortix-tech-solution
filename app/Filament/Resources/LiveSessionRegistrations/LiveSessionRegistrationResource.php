<?php

namespace App\Filament\Resources\LiveSessionRegistrations;

use App\Filament\Resources\LiveSessionRegistrations\Pages\ListLiveSessionRegistrations;
use App\Filament\Resources\LiveSessionRegistrations\Tables\LiveSessionRegistrationsTable;
use App\Models\LiveSessionRegistration;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class LiveSessionRegistrationResource extends Resource
{
    protected static ?string $model = LiveSessionRegistration::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedVideoCamera;

    protected static string|\UnitEnum|null $navigationGroup = 'Training';

    protected static ?string $navigationLabel = 'Live session';

    protected static ?int $navigationSort = 0;

    public static function canCreate(): bool
    {
        return false;
    }

    public static function table(Table $table): Table
    {
        return LiveSessionRegistrationsTable::configure($table);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListLiveSessionRegistrations::route('/'),
        ];
    }
}
