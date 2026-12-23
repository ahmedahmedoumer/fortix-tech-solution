<?php

namespace App\Filament\Resources\PageSections\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\KeyValue;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Illuminate\Support\Str;

class PageSectionForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Page Section')
                    ->description('Manage editable content blocks for each tab/section on the website.')
                    ->columns(2)
                    ->schema([
                        TextInput::make('title')
                            ->required()
                            ->maxLength(255)
                            ->live(onBlur: true)
                            ->afterStateUpdated(fn ($set, ?string $state) => $set('slug', Str::slug($state ?? ''))),
                        TextInput::make('slug')
                            ->required()
                            ->maxLength(255)
                            ->unique(ignoreRecord: true)
                            ->helperText('Used as HTML id for navigation anchors'),
                        Select::make('section_type')
                            ->options([
                                'hero' => 'Hero Banner',
                                'about' => 'About Us',
                                'services' => 'Services',
                                'products' => 'Products',
                                'stats' => 'Statistics',
                                'contact' => 'Contact',
                                'custom' => 'Custom Section',
                            ])
                            ->default('custom')
                            ->required(),
                        TextInput::make('subtitle')
                            ->maxLength(255)
                            ->columnSpanFull(),
                        RichEditor::make('content')
                            ->columnSpanFull(),
                        FileUpload::make('image')
                            ->image()
                            ->disk('public')
                            ->directory('sections'),
                        TextInput::make('sort_order')
                            ->numeric()
                            ->default(0),
                        Toggle::make('is_active')
                            ->default(true),
                        KeyValue::make('extra_data')
                            ->label('Extra Settings')
                            ->helperText('Additional key-value settings for this section')
                            ->columnSpanFull(),
                    ]),
            ]);
    }
}
