<?php

namespace App\Filament\Resources\JobOpenings\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class JobOpeningForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Job Details')
                    ->columns(2)
                    ->schema([
                        TextInput::make('title')
                            ->required()
                            ->maxLength(255)
                            ->columnSpanFull(),
                        TextInput::make('department')
                            ->maxLength(100),
                        TextInput::make('location')
                            ->maxLength(100)
                            ->placeholder('Addis Ababa, Ethiopia'),
                        Select::make('employment_type')
                            ->options([
                                'full-time' => 'Full Time',
                                'part-time' => 'Part Time',
                                'contract' => 'Contract',
                                'internship' => 'Internship',
                                'remote' => 'Remote',
                            ])
                            ->default('full-time')
                            ->required(),
                        DatePicker::make('deadline')
                            ->label('Application Deadline'),
                        TextInput::make('sort_order')
                            ->numeric()
                            ->default(0),
                        RichEditor::make('description')
                            ->required()
                            ->columnSpanFull(),
                        RichEditor::make('requirements')
                            ->columnSpanFull(),
                        TextInput::make('apply_email')
                            ->email()
                            ->maxLength(255),
                        TextInput::make('apply_link')
                            ->url()
                            ->maxLength(255),
                        Toggle::make('is_active')
                            ->default(true)
                            ->columnSpanFull(),
                    ]),
            ]);
    }
}
