<?php

namespace App\Filament\Pages;

use App\Services\SiteSettings;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Schemas\Components\Actions;
use Filament\Schemas\Components\Component;
use Filament\Schemas\Components\EmbeddedSchema;
use Filament\Schemas\Components\Form;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use UnitEnum;

class ManageSiteSettings extends Page
{
    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedCog6Tooth;

    protected static ?string $navigationLabel = 'Web Settings';

    protected static string|UnitEnum|null $navigationGroup = 'Website';

    protected static ?int $navigationSort = 1;

    protected static ?string $title = 'Web Settings';

    /**
     * @var array<string, mixed>|null
     */
    public ?array $data = [];

    public function mount(): void
    {
        $this->form->fill([
            'company_name' => SiteSettings::get('company_name'),
            'tagline' => SiteSettings::get('tagline'),
            'description' => SiteSettings::get('description'),
            'hero_title' => SiteSettings::get('hero_title'),
            'hero_subtitle' => SiteSettings::get('hero_subtitle'),
            'hero_cta_text' => SiteSettings::get('hero_cta_text'),
            'hero_cta_link' => SiteSettings::get('hero_cta_link'),
            'address' => SiteSettings::get('address'),
            'city' => SiteSettings::get('city'),
            'country' => SiteSettings::get('country'),
            'office_hours' => SiteSettings::get('office_hours'),
            'phone' => SiteSettings::get('phone'),
            'email' => SiteSettings::get('email'),
            'facebook' => SiteSettings::get('facebook'),
            'twitter' => SiteSettings::get('twitter'),
            'linkedin' => SiteSettings::get('linkedin'),
            'instagram' => SiteSettings::get('instagram'),
            'telegram' => SiteSettings::get('telegram'),
            'clients_count' => SiteSettings::get('clients_count'),
            'students_count' => SiteSettings::get('students_count'),
            'products_count' => SiteSettings::get('products_count'),
            'years_experience' => SiteSettings::get('years_experience'),
            'about_title' => SiteSettings::get('about_title'),
            'about_content' => SiteSettings::get('about_content'),
            'meta_title' => SiteSettings::get('meta_title'),
            'meta_description' => SiteSettings::get('meta_description'),
            'logo' => SiteSettings::get('logo'),
            'hero_image' => SiteSettings::get('hero_image'),
        ]);
    }

    public function save(): void
    {
        $data = $this->form->getState();

        SiteSettings::setMany($data);

        Notification::make()
            ->title('Settings saved successfully')
            ->success()
            ->send();
    }

    public function defaultForm(Schema $schema): Schema
    {
        return $schema
            ->statePath('data');
    }

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Company Information')
                    ->columns(2)
                    ->schema([
                        TextInput::make('company_name')
                            ->required()
                            ->maxLength(255),
                        TextInput::make('tagline')
                            ->maxLength(255),
                        Textarea::make('description')
                            ->rows(3)
                            ->columnSpanFull(),
                    ]),
                Section::make('Hero Section')
                    ->columns(2)
                    ->schema([
                        TextInput::make('hero_title')
                            ->maxLength(255)
                            ->columnSpanFull(),
                        Textarea::make('hero_subtitle')
                            ->rows(2)
                            ->columnSpanFull(),
                        TextInput::make('hero_cta_text')
                            ->label('CTA Button Text')
                            ->maxLength(50),
                        TextInput::make('hero_cta_link')
                            ->label('CTA Button Link')
                            ->maxLength(255),
                        FileUpload::make('hero_image')
                            ->image()
                            ->disk('public')
                            ->directory('settings'),
                        FileUpload::make('logo')
                            ->image()
                            ->disk('public')
                            ->directory('settings'),
                    ]),
                Section::make('About Section')
                    ->schema([
                        TextInput::make('about_title')
                            ->maxLength(255),
                        Textarea::make('about_content')
                            ->rows(5),
                    ]),
                Section::make('Statistics')
                    ->description('Displayed on the homepage stats bar')
                    ->columns(2)
                    ->schema([
                        TextInput::make('clients_count')
                            ->label('Trusted Clients')
                            ->placeholder('100+'),
                        TextInput::make('students_count')
                            ->label('Students Taught')
                            ->placeholder('1,000+'),
                        TextInput::make('products_count')
                            ->label('Products')
                            ->placeholder('5+'),
                        TextInput::make('years_experience')
                            ->label('Years Experience')
                            ->placeholder('5+'),
                    ]),
                Section::make('Contact & Location')
                    ->columns(2)
                    ->schema([
                        TextInput::make('address')
                            ->columnSpanFull(),
                        TextInput::make('city'),
                        TextInput::make('country'),
                        TextInput::make('office_hours')
                            ->columnSpanFull(),
                        TextInput::make('phone')
                            ->tel(),
                        TextInput::make('email')
                            ->email(),
                    ]),
                Section::make('Social Media')
                    ->columns(2)
                    ->schema([
                        TextInput::make('facebook')->url(),
                        TextInput::make('twitter')->url(),
                        TextInput::make('linkedin')->url(),
                        TextInput::make('instagram')->url(),
                        TextInput::make('telegram')->url(),
                    ]),
                Section::make('SEO')
                    ->schema([
                        TextInput::make('meta_title')
                            ->maxLength(255),
                        Textarea::make('meta_description')
                            ->rows(2)
                            ->maxLength(500),
                    ]),
            ]);
    }

    public function content(Schema $schema): Schema
    {
        return $schema
            ->components([
                $this->getFormContentComponent(),
            ]);
    }

    public function getFormContentComponent(): Component
    {
        return Form::make([EmbeddedSchema::make('form')])
            ->id('form')
            ->livewireSubmitHandler('save')
            ->footer([
                Actions::make([
                    Action::make('save')
                        ->label('Save Settings')
                        ->submit('save')
                        ->keyBindings(['mod+s']),
                ])
                    ->alignment('start')
                    ->key('form-actions'),
            ]);
    }
}
