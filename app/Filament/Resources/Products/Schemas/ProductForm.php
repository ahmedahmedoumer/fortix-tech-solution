<?php

namespace App\Filament\Resources\Products\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Illuminate\Support\Str;

class ProductForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Software Product')
                    ->description('Showcase Fortix platforms and client solutions on the website.')
                    ->columns(2)
                    ->schema([
                        TextInput::make('name')
                            ->required()
                            ->maxLength(255)
                            ->live(onBlur: true)
                            ->afterStateUpdated(fn ($set, ?string $state) => $set('slug', Str::slug($state ?? ''))),
                        TextInput::make('slug')
                            ->required()
                            ->maxLength(255)
                            ->unique(ignoreRecord: true),
                        TextInput::make('url')
                            ->label('Website URL')
                            ->url()
                            ->maxLength(255),
                        TextInput::make('category')
                            ->maxLength(100)
                            ->placeholder('SaaS, E-commerce, ERP...'),
                        Select::make('product_type')
                            ->options([
                                'fortix' => 'Fortix Product (we own & operate)',
                                'client' => 'Client Solution (full client ownership)',
                            ])
                            ->default('fortix')
                            ->required(),
                        Textarea::make('description')
                            ->required()
                            ->rows(3)
                            ->columnSpanFull(),
                        TextInput::make('stat_label')
                            ->placeholder('Trusted Clients'),
                        TextInput::make('stat_value')
                            ->placeholder('100+'),
                        FileUpload::make('image')
                            ->image()
                            ->disk('public')
                            ->directory('products'),
                        TextInput::make('icon')
                            ->placeholder('heroicon name or emoji'),
                        TextInput::make('sort_order')
                            ->numeric()
                            ->default(0),
                        Toggle::make('is_active')
                            ->default(true),
                        Toggle::make('is_featured')
                            ->default(false),
                    ]),
            ]);
    }
}
