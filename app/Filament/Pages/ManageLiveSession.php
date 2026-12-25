<?php

namespace App\Filament\Pages;

use App\Support\LiveSession;
use App\Support\LiveSessionSettings;
use BackedEnum;
use Carbon\CarbonImmutable;
use Filament\Actions\Action;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Schemas\Components\Actions;
use Filament\Schemas\Components\Component;
use Filament\Schemas\Components\EmbeddedSchema;
use Filament\Schemas\Components\Form;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Illuminate\Support\Str;
use UnitEnum;

class ManageLiveSession extends Page
{
    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedAdjustmentsHorizontal;

    protected static ?string $navigationLabel = 'Session settings';

    protected static string|UnitEnum|null $navigationGroup = 'Free session';

    protected static ?int $navigationSort = 2;

    protected static ?string $title = 'Free session settings';

    /**
     * @var array<string, mixed>|null
     */
    public ?array $data = [];

    public function mount(): void
    {
        $this->form->fill($this->toForm(LiveSessionSettings::current()));
    }

    public function save(): void
    {
        $data = $this->form->getState();

        if (filled($data['starts_at'])) {
            $data['starts_at'] = CarbonImmutable::parse($data['starts_at'])->format('Y-m-d H:i');
        }

        $data['duration_minutes'] = (int) $data['duration_minutes'];
        $data['days'] = (int) $data['days'];
        $data['checklist']['items'] = array_map(fn (array $item) => $item['text'], $data['checklist']['items']);
        $data['gifts'] = array_map(fn (array $item) => $item['text'], $data['gifts']);

        LiveSessionSettings::save($data);

        Notification::make()->title('Saved. The website is updated.')->success()->send();
    }

    protected function getHeaderActions(): array
    {
        return [
            Action::make('view')
                ->label('View website')
                ->icon(Heroicon::OutlinedArrowTopRightOnSquare)
                ->color('gray')
                ->url(route('home'))
                ->openUrlInNewTab(),
            Action::make('restore')
                ->label('Restore defaults')
                ->color('gray')
                ->requiresConfirmation()
                ->modalDescription('This removes everything saved on this page, including the date, live link and teachers. Registrations are not touched.')
                ->action(function () {
                    LiveSessionSettings::restoreDefaults();
                    $this->form->fill($this->toForm(LiveSessionSettings::current()));
                    Notification::make()->title('Defaults restored')->success()->send();
                }),
        ];
    }

    public function defaultForm(Schema $schema): Schema
    {
        return $schema->statePath('data');
    }

    public function form(Schema $schema): Schema
    {
        return $schema->components([
            Tabs::make('Session')->persistTabInQueryString()->tabs([
                Tab::make('Session')->icon(Heroicon::OutlinedCalendarDays)->schema([
                    Toggle::make('enabled')
                        ->label('Show the free session on the homepage')
                        ->helperText('When this is off, the normal company homepage is shown and registration is closed.'),
                    self::text('name', 'Session name', 120),
                    Grid::make(3)->schema([
                        DateTimePicker::make('starts_at')
                            ->label('First day and time in Addis Ababa')
                            ->seconds(false)
                            ->live()
                            ->helperText(fn (?string $state, Get $get) => self::clockPreview($state, (int) $get('days'), (int) $get('duration_minutes'))),
                        TextInput::make('duration_minutes')
                            ->label('Length of one day')
                            ->suffix('minutes')
                            ->integer()
                            ->minValue(15)
                            ->maxValue(600)
                            ->live(onBlur: true)
                            ->required(),
                        TextInput::make('days')
                            ->label('Days in a row')
                            ->helperText('At the same time each day.')
                            ->integer()
                            ->minValue(1)
                            ->maxValue(7)
                            ->live(onBlur: true)
                            ->required(),
                    ]),
                    self::text('platform', 'Where', 80),
                    TextInput::make('join_url')
                        ->label('Live link')
                        ->url()
                        ->maxLength(500)
                        ->helperText('Shown only after someone registers. Leave empty until you have it.'),
                    TextInput::make('id')
                        ->label('Session code')
                        ->required()
                        ->maxLength(64)
                        ->regex('/^[a-z0-9\-]+$/')
                        ->validationMessages(['regex' => 'Use only small letters, numbers and dashes.'])
                        ->helperText('Change this only for a new session, for example live-session-2. The same phone can then register again, and the statistics start from zero.'),
                ]),
                Tab::make('Top of page')->icon(Heroicon::OutlinedSparkles)->schema([
                    self::text('hero.eyebrow', 'Small label', 80),
                    self::text('hero.headline', 'Headline, first line', 80),
                    self::text('hero.headline_accent', 'Headline, colored line', 80, required: false),
                    self::area('hero.sub', 'Promise'),
                    self::text('hero.note', 'Note under the button', 160, required: false),
                    Section::make('Google and link sharing')->collapsed()->schema([
                        TextInput::make('seo.title')->label('Page title')->required()->maxLength(120),
                        Textarea::make('seo.description')->label('Description')->required()->rows(2)->maxLength(320),
                    ]),
                ]),
                Tab::make('Topics')->icon(Heroicon::OutlinedListBullet)->schema([
                    self::text('learn.title', 'Title', 120),
                    self::area('learn.intro', 'Introduction', required: false),
                    self::cards('learn.items', 'Topics')->schema([
                        self::icon(),
                        self::text('title', 'Title', 120),
                        self::area('text', 'Text'),
                    ]),
                ]),
                Tab::make('Guide')->icon(Heroicon::OutlinedClipboardDocumentCheck)->schema([
                    Section::make('Software finder and cost calculator')->collapsible()->schema([
                        Toggle::make('try.enabled')->label('Show the two tools'),
                        self::text('try.title', 'Title', 120),
                        self::area('try.intro', 'Introduction', required: false),
                    ]),
                    Section::make('Three ways to get software')->collapsible()->schema([
                        self::text('ways.title', 'Title', 120),
                        self::area('ways.intro', 'Introduction', required: false),
                        self::cards('ways.cards', 'Ways')->schema([
                            Grid::make(2)->schema([
                                self::icon(),
                                Select::make('interest')
                                    ->label('Selects this answer in the form')
                                    ->options(array_map(fn (array $label) => $label['en'], config('live_session.form.interests')))
                                    ->required(),
                            ]),
                            self::text('title', 'Title', 120),
                            self::area('best', 'Best when'),
                            self::area('cost', 'Cost'),
                            self::area('watch', 'Watch out for'),
                            self::text('button', 'Button', 60),
                        ]),
                    ]),
                    Section::make('Buying checklist')->collapsible()->schema([
                        self::text('checklist.title', 'Title', 120),
                        self::area('checklist.intro', 'Introduction', required: false),
                        self::cards('checklist.items', 'Points', 'text.en')->schema([self::text('text', 'Point', 200)]),
                    ]),
                    Section::make('Tools')->collapsible()->schema([
                        self::text('tools.title', 'Title', 120),
                        self::text('tools.free_title', 'Title of the free list', 120),
                        self::cards('tools.free', 'Free software', 'name')->schema(self::tool()),
                        self::text('tools.build_title', 'Title of the build list', 120),
                        self::cards('tools.build', 'Tools to build with', 'name')->schema(self::tool()),
                    ]),
                ]),
                Tab::make('People')->icon(Heroicon::OutlinedUserGroup)->schema([
                    self::cards('teachers', 'Teachers', 'name.en')
                        ->helperText('Hidden on the website while empty.')
                        ->schema([
                            self::text('name', 'Name', 120),
                            self::text('role', 'Role', 120),
                            Grid::make(2)->schema([
                                TextInput::make('company')->maxLength(120),
                                TextInput::make('years')->label('Years of experience')->integer()->minValue(0)->maxValue(60),
                            ]),
                            self::photo(),
                        ]),
                    self::cards('testimonials', 'Testimonials', 'name')
                        ->helperText('Real quotes only, used with permission. Hidden while empty.')
                        ->schema([
                            self::area('quote', 'Quote'),
                            TextInput::make('name')->required()->maxLength(120),
                            self::text('role', 'Role or business', 120),
                            self::photo(),
                        ]),
                    self::cards('gifts', 'Gifts and offers', 'text.en')
                        ->helperText('Only what you can really deliver. Hidden while empty.')
                        ->schema([self::text('text', 'Gift', 200)]),
                ]),
                Tab::make('FAQ')->icon(Heroicon::OutlinedQuestionMarkCircle)->schema([
                    self::cards('faq', 'Questions', 'q.en')->schema([
                        self::text('q', 'Question', 200),
                        self::area('a', 'Answer', max: 1000),
                    ]),
                ]),
            ]),
        ]);
    }

    public function content(Schema $schema): Schema
    {
        return $schema->components([$this->getFormContentComponent()]);
    }

    public function getFormContentComponent(): Component
    {
        return Form::make([EmbeddedSchema::make('form')])
            ->id('form')
            ->livewireSubmitHandler('save')
            ->footer([
                Actions::make([
                    Action::make('save')->label('Save')->submit('save')->keyBindings(['mod+s']),
                ])->alignment('start'),
            ]);
    }

    /**
     * Repeaters need named fields, while the config keeps plain en/am pairs.
     *
     * @param  array<string, mixed>  $values
     * @return array<string, mixed>
     */
    private function toForm(array $values): array
    {
        $values['checklist']['items'] = array_map(fn (array $text) => ['text' => $text], $values['checklist']['items']);
        $values['gifts'] = array_map(fn (array $text) => ['text' => $text], $values['gifts']);

        return $values;
    }

    private static function clockPreview(?string $state, int $days, int $minutes): string
    {
        $start = LiveSession::parseStart($state);

        if (! $start) {
            return 'While empty, the website says the date is coming soon.';
        }

        $date = LiveSession::dateLabel($start, min(7, max(1, $days)));
        $time = LiveSession::timeLabel($start, max(1, $minutes));

        return 'Visitors see: '.$date['en'].', '.$time['en'].' · '.$date['am'].'፣ '.$time['am'];
    }

    private static function text(string $path, string $label, int $max, bool $required = true): Grid
    {
        return Grid::make(2)->schema([
            TextInput::make("{$path}.en")->label("{$label} (English)")->required($required)->maxLength($max),
            TextInput::make("{$path}.am")->label("{$label} (አማርኛ)")->maxLength($max),
        ]);
    }

    private static function area(string $path, string $label, bool $required = true, int $max = 500): Grid
    {
        return Grid::make(2)->schema([
            Textarea::make("{$path}.en")->label("{$label} (English)")->required($required)->rows(2)->autosize()->maxLength($max),
            Textarea::make("{$path}.am")->label("{$label} (አማርኛ)")->rows(2)->autosize()->maxLength($max),
        ]);
    }

    private static function cards(string $path, string $label, string $title = 'title.en'): Repeater
    {
        return Repeater::make($path)
            ->label($label)
            ->itemLabel(fn (array $state) => data_get($state, $title) ?: 'New item')
            ->collapsed()
            ->reorderableWithButtons()
            ->defaultItems(0)
            ->maxItems(20);
    }

    private static function icon(): Select
    {
        return Select::make('icon')
            ->options(array_combine(LiveSession::ICONS, array_map(Str::headline(...), LiveSession::ICONS)))
            ->default('lightbulb')
            ->required();
    }

    private static function photo(): FileUpload
    {
        return FileUpload::make('photo')
            ->label('Photo')
            ->image()
            ->imageResizeMode('cover')
            ->imageCropAspectRatio('1:1')
            ->imageResizeTargetWidth('320')
            ->imageResizeTargetHeight('320')
            ->disk('public')
            ->directory('live-session')
            ->maxSize(4096);
    }

    /**
     * @return array<int, Component>
     */
    private static function tool(): array
    {
        return [
            TextInput::make('name')->required()->maxLength(80),
            self::area('text', 'What it is for'),
        ];
    }
}
