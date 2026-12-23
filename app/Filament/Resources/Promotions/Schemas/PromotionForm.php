<?php

namespace App\Filament\Resources\Promotions\Schemas;

use App\Models\Promotion;
use Filament\Forms\Components\ColorPicker;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class PromotionForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Promotion Content')
                    ->columns(2)
                    ->schema([
                        TextInput::make('title')
                            ->required()
                            ->maxLength(255)
                            ->columnSpanFull(),
                        Textarea::make('description')
                            ->rows(3)
                            ->columnSpanFull(),
                        Select::make('template')
                            ->options(Promotion::TEMPLATES)
                            ->default('banner')
                            ->required()
                            ->helperText('Choose how this promotion appears on the website.'),
                        ColorPicker::make('background_color')
                            ->label('Background Color'),
                        FileUpload::make('image')
                            ->image()
                            ->disk('public')
                            ->directory('promotions')
                            ->columnSpanFull(),
                        TextInput::make('link')
                            ->label('Link URL')
                            ->url()
                            ->maxLength(255),
                        TextInput::make('button_text')
                            ->maxLength(50)
                            ->placeholder('Learn More'),
                        DatePicker::make('starts_at'),
                        DatePicker::make('ends_at'),
                        TextInput::make('sort_order')
                            ->numeric()
                            ->default(0),
                        Toggle::make('is_active')
                            ->default(true),
                    ]),
            ]);
    }
}
