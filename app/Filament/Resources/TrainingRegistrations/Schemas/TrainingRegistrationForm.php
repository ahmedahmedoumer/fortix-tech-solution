<?php

namespace App\Filament\Resources\TrainingRegistrations\Schemas;

use App\Support\TrainingCatalog;
use Filament\Forms\Components\CheckboxList;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class TrainingRegistrationForm
{
    public static function configure(Schema $schema): Schema
    {
        $sessions = collect(TrainingCatalog::sessions())
            ->mapWithKeys(fn (array $session) => [$session['id'] => $session['title_en']])
            ->all();

        return $schema
            ->components([
                Section::make('Registration')
                    ->columns(2)
                    ->schema([
                        TextInput::make('name')->required()->maxLength(120),
                        TextInput::make('phone')->required()->maxLength(40),
                        TextInput::make('email')->email()->required()->maxLength(160),
                        TextInput::make('business_type')->required()->maxLength(80),
                        Toggle::make('claims_stock_gift')->label('Claims stock system gift'),
                        CheckboxList::make('sessions')
                            ->options($sessions)
                            ->columns(1)
                            ->columnSpanFull()
                            ->required(),
                    ]),
            ]);
    }
}
