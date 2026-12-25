<?php

namespace Tests\Feature;

use App\Filament\Pages\ManageLiveSession;
use App\Filament\Resources\LiveSessionRegistrations\Pages\ListLiveSessionRegistrations;
use App\Filament\Widgets\LiveSessionStats;
use App\Mail\LiveSessionConfirmationMail;
use App\Models\LiveSessionRegistration;
use App\Models\SiteSetting;
use App\Models\User;
use App\Services\SiteSettings;
use App\Support\LiveSession;
use Carbon\Carbon;
use Carbon\CarbonImmutable;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Livewire\Livewire;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class LiveSessionRegistrationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Carbon::setTestNow('2027-01-05 10:00:00');
        config([
            'live_session.enabled' => true,
            'live_session.id' => 'test-session',
            'live_session.starts_at' => '2027-01-10 14:00',
            'live_session.join_url' => 'https://meet.example.com/abc',
        ]);
    }

    protected function tearDown(): void
    {
        Carbon::setTestNow();
        parent::tearDown();
    }

    private function register(array $data = [])
    {
        return $this->post(route('live-session.register'), [
            'full_name' => 'Sara Bekele',
            'phone' => '0911223344',
            'business_type' => 'retail',
            'consent' => '1',
            ...$data,
        ]);
    }

    public function test_homepage_shows_both_clocks_and_the_form_but_not_the_live_link(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('2:00 PM (8:00 Ethiopian time)')
            ->assertSee('8:00 ከሰዓት (2:00 PM)')
            ->assertSee('እሑድ፣ ጥር 2፣ 2019 ዓ.ም')
            ->assertSee('2027-01-10T14:00:00+03:00')
            ->assertSee('id="live-session-form"', false)
            ->assertSee('og-live-session.jpg')
            ->assertDontSee('meet.example.com');
    }

    public function test_homepage_works_without_a_date(): void
    {
        config(['live_session.starts_at' => null]);

        $this->get('/')->assertOk()
            ->assertSee('The date will be announced soon')
            ->assertDontSee('data-session-countdown', false);
        $this->get(route('live-session.ics'))->assertNotFound();
        $this->register()->assertSessionHasNoErrors();
        $this->get('/')->assertOk()->assertSee('You are registered!');
    }

    public function test_switching_the_session_off_restores_the_company_hero(): void
    {
        config(['live_session.enabled' => false]);

        $this->get('/')->assertOk()
            ->assertSee('move your business forward')
            ->assertDontSee('id="live-session-form"', false)
            ->assertDontSee('#register');
        $this->register()->assertSessionHasErrors(['form' => 'closed']);
    }

    public function test_registration_is_closed_after_the_session(): void
    {
        Carbon::setTestNow('2027-01-10 16:01:00+03:00');

        $this->get('/')->assertOk()->assertSee('This session has ended')->assertDontSee('id="live-session-form"', false);
        $this->register()->assertSessionHasErrors(['form' => 'closed']);
        $this->assertDatabaseCount('live_session_registrations', 0);
    }

    public function test_visitor_registers_and_sees_the_next_steps(): void
    {
        Mail::fake();

        $this->register([
            'business_name' => 'Sara Shop',
            'interest' => 'free',
            'email' => 'sara@example.com',
            'telegram' => 'https://t.me/sara_b',
            'learning_goal' => 'ድረ-ገጽ መገንባት',
            'locale' => 'am',
        ])->assertRedirect(route('home').'#register')->assertSessionHasNoErrors();

        $this->assertDatabaseHas('live_session_registrations', [
            'session_key' => 'test-session',
            'phone' => '+251911223344',
            'business_type' => 'retail',
            'business_name' => 'Sara Shop',
            'interest' => 'free',
            'status' => 'new',
            'telegram' => 'sara_b',
            'learning_goal' => 'ድረ-ገጽ መገንባት',
            'locale' => 'am',
        ]);
        $this->assertNotNull(LiveSessionRegistration::query()->first()->consented_at);

        Mail::assertSent(LiveSessionConfirmationMail::class, function (LiveSessionConfirmationMail $mail) {
            $mail->assertSeeInHtml('8:00 ከሰዓት');

            return $mail->hasTo('sara@example.com');
        });

        $this->get('/')
            ->assertSee('ተመዝግበዋል!')
            ->assertSee('https://t.me/skillxplus')
            ->assertSee('https://meet.example.com/abc')
            ->assertSee('calendar.google.com')
            ->assertSee(route('live-session.ics'))
            ->assertSee('Share with a friend');
        $this->get('/?another=1')->assertSee('id="live-session-form"', false);
    }

    public function test_same_phone_is_saved_once_per_session(): void
    {
        $this->register();
        $this->register(['phone' => '+251 91 122 3344', 'full_name' => 'Someone Else'])->assertSessionHasNoErrors();

        $this->assertSame(['Sara Bekele'], LiveSessionRegistration::query()->pluck('full_name')->all());
        $this->get('/')->assertSee('already registered');

        config(['live_session.id' => 'next-session']);
        $this->register();
        $this->assertDatabaseCount('live_session_registrations', 2);
    }

    #[DataProvider('phones')]
    public function test_phone_formats(string $input, ?string $expected): void
    {
        $this->assertSame($expected, LiveSession::normalizePhone($input));
    }

    public static function phones(): array
    {
        return [
            ['0911223344', '+251911223344'],
            ['+251911223344', '+251911223344'],
            ['251911223344', '+251911223344'],
            ['+251 0911-22-33-44', '+251911223344'],
            ['0711223344', '+251711223344'],
            ['091122334', null],
            ['09112233445', null],
            ['0811223344', null],
            ['+14155550123', null],
            ['hello', null],
        ];
    }

    public function test_invalid_input_returns_friendly_message_keys(): void
    {
        $this->register([
            'full_name' => '',
            'phone' => '12345',
            'business_type' => 'king',
            'email' => 'nope',
            'telegram' => 'a b',
            'consent' => null,
        ])->assertRedirect(route('home').'#register')->assertSessionHasErrors([
            'full_name' => 'name_required',
            'phone' => 'phone_invalid',
            'business_type' => 'business_type_required',
            'email' => 'email_invalid',
            'telegram' => 'telegram_invalid',
            'consent' => 'consent_required',
        ]);

        $this->assertDatabaseCount('live_session_registrations', 0);
    }

    public function test_errors_and_typed_values_are_shown_after_the_redirect(): void
    {
        $this->followingRedirects();

        $this->register(['phone' => '12345'])
            ->assertOk()
            ->assertSee('value="12345"', false)
            ->assertSee(config('live_session.errors.phone_invalid.en'))
            ->assertSee(config('live_session.errors.phone_invalid.am'));
    }

    public function test_every_error_key_has_both_languages(): void
    {
        foreach (config('live_session.errors') as $key => $text) {
            $this->assertNotEmpty($text['en'], $key);
            $this->assertNotEmpty($text['am'], $key);
        }
    }

    public function test_honeypot_blocks_bots(): void
    {
        $this->register(['fax_number' => 'http://spam.example'])->assertSessionHasErrors(['form' => 'failed']);
        $this->assertDatabaseCount('live_session_registrations', 0);
    }

    public function test_repeated_tries_are_limited_per_phone_not_per_network(): void
    {
        foreach (range(1, 6) as $i) {
            $this->register();
        }
        $this->register()->assertSessionHasErrors(['form' => 'too_many']);
        $this->register(['phone' => '0911223355']);

        $this->assertDatabaseCount('live_session_registrations', 2);
    }

    public function test_calendar_file(): void
    {
        $this->get(route('live-session.ics'))
            ->assertOk()
            ->assertSee('DTSTART:20270110T110000Z', false)
            ->assertSee('DTEND:20270110T130000Z', false);
    }

    public function test_ethiopian_dates_and_clock(): void
    {
        $this->assertSame([2019, 4, 23], LiveSession::ethiopianDate(CarbonImmutable::parse('2027-01-01')));
        $this->assertSame([2019, 1, 1], LiveSession::ethiopianDate(CarbonImmutable::parse('2026-09-11')));
        $this->assertSame([2015, 13, 6], LiveSession::ethiopianDate(CarbonImmutable::parse('2023-09-11')));
        $this->assertSame([2016, 1, 1], LiveSession::ethiopianDate(CarbonImmutable::parse('2023-09-12')));

        $this->assertSame(['8:00', 'ከሰዓት'], LiveSession::ethiopianClock(CarbonImmutable::parse('14:00')));
        $this->assertSame(['2:00', 'ምሽት'], LiveSession::ethiopianClock(CarbonImmutable::parse('20:00')));
        $this->assertSame(['12:30', 'ጠዋት'], LiveSession::ethiopianClock(CarbonImmutable::parse('06:30')));
    }

    public function test_only_admins_can_export(): void
    {
        $this->register(['full_name' => '=HYPERLINK("x")']);

        $this->get(route('live-session.export', 'csv'))->assertForbidden();

        $this->actingAs(User::factory()->create());
        $csv = file_get_contents($this->get(route('live-session.export', 'csv'))->assertOk()->baseResponse->getFile()->getPathname());
        $this->assertStringStartsWith("\u{FEFF}", $csv);
        $this->assertStringContainsString('+251 91 122 3344', $csv);
        $this->assertStringContainsString("'=HYPERLINK", $csv);

        $xlsx = file_get_contents($this->get(route('live-session.export', 'xlsx'))->assertOk()->baseResponse->getFile()->getPathname());
        $this->assertStringStartsWith('PK', $xlsx);
    }

    public function test_admin_list_renders(): void
    {
        $this->register(['learning_goal' => 'Laravel']);

        $this->actingAs(User::factory()->create())
            ->get('/admin/live-session-registrations')
            ->assertOk()
            ->assertSee('Sara Bekele')
            ->assertSee('Export Excel')
            ->assertSee('Laravel');
    }

    public function test_placeholder_contact_details_are_never_shown(): void
    {
        foreach (['email' => 'info@fortixtech.com', 'phone' => '+251 911 000 000'] as $key => $value) {
            SiteSetting::query()->create(['group' => 'contact', 'key' => $key, 'value' => $value, 'type' => 'text', 'label' => $key]);
        }
        SiteSettings::forget();

        $this->get('/')
            ->assertSee('info@fortixtechsolution.com')
            ->assertDontSee('info@fortixtech.com')
            ->assertDontSee('911 000 000')
            ->assertDontSee('XXX XXX')
            ->assertSee('https://t.me/skillxplus');
    }

    public function test_english_is_the_default_language(): void
    {
        $this->get('/')
            ->assertSee('data-ui-lang="en"', false)
            ->assertSee('<title>Free Live Session for Business Owners', false);
    }

    public function test_types_added_in_admin_can_be_chosen(): void
    {
        SiteSettings::set('training_extra_business_types', "Pharmacy\nConstruction");

        $this->get('/')->assertSee('value="Pharmacy"', false);
        $this->register(['business_type' => 'Pharmacy'])->assertSessionHasNoErrors();
        $this->assertSame('Pharmacy', LiveSessionRegistration::query()->first()->businessTypeLabel());
    }

    public function test_first_version_registrations_stay_readable(): void
    {
        LiveSessionRegistration::query()->create(['session_key' => 'test-session', 'full_name' => 'Old Visitor', 'phone' => '+251911000001', 'role' => 'freelancer']);

        $this->actingAs(User::factory()->create())
            ->get('/admin/live-session-registrations')
            ->assertOk()
            ->assertSee('Freelancer');
    }

    public function test_admin_edits_the_session_and_the_website_changes(): void
    {
        $this->actingAs(User::factory()->create());
        $this->get('/admin/manage-live-session')->assertOk()->assertSee('Session settings');

        Livewire::test(ManageLiveSession::class)
            ->assertSee('8:00 ከሰዓት')
            ->fillForm([
                'starts_at' => '2027-02-06 20:00:00',
                'hero.headline.en' => 'A new headline',
                'hero.headline.am' => null,
                'gifts' => [['text' => ['en' => 'Free checklist', 'am' => null]]],
            ])
            ->call('save')
            ->assertHasNoFormErrors();

        $saved = json_decode(SiteSetting::query()->where('key', 'live_session_overrides')->value('value'), true);
        $this->assertEqualsCanonicalizing(['starts_at', 'hero.headline', 'gifts'], array_keys($saved));

        $this->get('/')
            ->assertSee('A new headline')
            ->assertSee('Free checklist')
            ->assertSee('2:00 ምሽት (8:00 PM)')
            ->assertSee('What should I check before I buy?');

        Livewire::test(ManageLiveSession::class)->callAction('restore');
        $this->get('/')->assertDontSee('A new headline')->assertSee('Choose the right software');
    }

    public function test_admin_follows_up_a_registration(): void
    {
        $this->register();
        $this->actingAs(User::factory()->create());
        $record = LiveSessionRegistration::query()->first();

        Livewire::test(ListLiveSessionRegistrations::class)
            ->assertCanSeeTableRecords([$record])
            ->callTableAction('edit', $record, ['status' => 'interested', 'notes' => 'Wants stock software'])
            ->assertHasNoTableActionErrors()
            ->set('activeTab', 'new')
            ->assertCanNotSeeTableRecords([$record]);

        $this->assertSame(['interested', 'Wants stock software'], [$record->refresh()->status, $record->notes]);

        Livewire::test(LiveSessionStats::class)->assertSee('Shop / retail');
    }
}
