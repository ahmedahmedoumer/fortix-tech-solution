<?php

namespace App\Filament\Pages;

use App\Models\SiteSetting;
use App\Services\SiteSettings;
use App\Support\TrainingCatalog;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Forms\Components\Textarea;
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

class ManageBusinessTypes extends Page
{
    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedBuildingStorefront;

    protected static ?string $navigationLabel = 'Business types';

    protected static string|UnitEnum|null $navigationGroup = 'Training';

    protected static ?int $navigationSort = 2;

    protected static ?string $title = 'Business types';

    /**
     * @var array<string, mixed>|null
     */
    public ?array $data = [];

    public function mount(): void
    {
        $this->form->fill([
            'extra_business_types' => implode("\n", TrainingCatalog::extraBusinessTypes()),
        ]);
    }

    public function save(): void
    {
        $raw = (string) ($this->form->getState()['extra_business_types'] ?? '');
        $lines = preg_split('/\r\n|\r|\n/', $raw) ?: [];
        $names = [];

        foreach ($lines as $line) {
            $name = trim($line);
            if ($name === '' || strcasecmp($name, 'Other') === 0 || strcasecmp($name, 'Add your business') === 0) {
                continue;
            }
            $names[$name] = $name;
        }

        $setting = SiteSetting::query()->firstOrNew(['key' => 'training_extra_business_types']);
        if (! $setting->exists) {
            $setting->group = 'training';
            $setting->type = 'textarea';
            $setting->label = 'Extra business types';
        }
        $setting->value = implode("\n", $names);
        $setting->save();
        SiteSettings::forget();

        $this->form->fill([
            'extra_business_types' => implode("\n", $names),
        ]);

        Notification::make()
            ->title('Business types saved')
            ->success()
            ->send();
    }

    public function defaultForm(Schema $schema): Schema
    {
        return $schema->statePath('data');
    }

    public function form(Schema $schema): Schema
    {
        $seed = collect(config('training.business_types', []))
            ->reject(fn (string $type) => $type === 'Other')
            ->implode(', ');

        return $schema
            ->components([
                Section::make('Add a business type')
                    ->description('The registration list already includes '.$seed.'. Add more names below, one per line. People whose business is not listed still choose Add your business and type the name.')
                    ->schema([
                        Textarea::make('extra_business_types')
                            ->label('Extra types')
                            ->rows(8)
                            ->placeholder("Pharmacy\nConstruction\nCafe"),
                    ]),
            ]);
    }

    public function content(Schema $schema): Schema
    {
        return $schema->components([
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
                        ->label('Save list')
                        ->submit('save')
                        ->keyBindings(['mod+s']),
                ])->alignment('start'),
            ]);
    }
}
