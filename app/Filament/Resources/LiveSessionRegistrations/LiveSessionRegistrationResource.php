<?php

namespace App\Filament\Resources\LiveSessionRegistrations;

use App\Filament\Resources\LiveSessionRegistrations\Pages\ListLiveSessionRegistrations;
use App\Filament\Resources\LiveSessionRegistrations\Tables\LiveSessionRegistrationsTable;
use App\Models\LiveSessionRegistration;
use BackedEnum;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class LiveSessionRegistrationResource extends Resource
{
    protected static ?string $model = LiveSessionRegistration::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedUserGroup;

    protected static string|\UnitEnum|null $navigationGroup = 'Free session';

    protected static ?string $navigationLabel = 'Registrations';

    protected static ?int $navigationSort = 1;

    protected static ?string $modelLabel = 'registration';

    protected static ?string $slug = 'live-session-registrations';

    public static function getNavigationBadge(): ?string
    {
        $new = LiveSessionRegistration::query()->where('status', 'new')->count();

        return $new ? (string) $new : null;
    }

    public static function getNavigationBadgeTooltip(): ?string
    {
        return 'Not contacted yet';
    }

    public static function canCreate(): bool
    {
        return false;
    }

    public static function form(Schema $schema): Schema
    {
        return $schema->columns(1)->components([
            Select::make('status')->options(LiveSessionRegistration::STATUSES)->required(),
            Textarea::make('notes')->label('Notes (only visible here)')->rows(5)->maxLength(5000),
            TextInput::make('full_name')->label('Name')->required()->maxLength(120),
            TextInput::make('business_name')->maxLength(120),
            Select::make('business_type')->options(LiveSessionRegistrationsTable::businessTypes()),
            Select::make('interest')->label('Needs most')->options(LiveSessionRegistrationsTable::interests()),
            TextInput::make('learning_goal')->label('Problem to solve')->maxLength(200),
            TextInput::make('phone')->disabled(),
            TextInput::make('email')->email()->maxLength(160),
        ]);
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
