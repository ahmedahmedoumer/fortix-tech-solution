<?php

namespace App\Filament\Resources\NavigationItems\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class NavigationItemForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Navigation Tab')
                    ->description('Add, edit, or remove navigation tabs. Use anchor for same-page sections (e.g. "about") or URL for external pages.')
                    ->columns(2)
                    ->schema([
                        TextInput::make('label')
                            ->required()
                            ->maxLength(100),
                        Select::make('location')
                            ->options([
                                'header' => 'Header Navigation',
                                'footer' => 'Footer Navigation',
                            ])
                            ->default('header')
                            ->required(),
                        TextInput::make('anchor')
                            ->label('Section Anchor')
                            ->placeholder('about, services, contact')
                            ->helperText('For same-page links like #about'),
                        TextInput::make('url')
                            ->label('Page URL')
                            ->placeholder('/news, /careers')
                            ->helperText('Leave empty if using anchor'),
                        TextInput::make('sort_order')
                            ->numeric()
                            ->default(0),
                        Toggle::make('is_active')
                            ->default(true),
                        Toggle::make('opens_new_tab')
                            ->default(false),
                    ]),
            ]);
    }
}
