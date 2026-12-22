<?php

namespace Tests\Feature;

use App\Mail\SessionReminderMail;
use App\Models\SiteSetting;
use App\Models\TrainingRegistration;
use App\Models\User;
use App\Services\SiteSettings;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class TrainingRegistrationTest extends TestCase
{
    use RefreshDatabase;

    public function test_homepage_lists_clients_sessions_and_new_industries(): void
    {
        $response = $this->get('/');

        $response->assertOk();
        $response->assertSee('Rama Manufacturing');
        $response->assertSee('Kiosk App');
        $response->assertSee('Taha Furniture');
        $response->assertSee('ነፃ ስልጠና ይመዝገቡ');
        $response->assertDontSee('[ADD RESULT]');
        $response->assertDontSee('[ADD CLIENT QUOTE]');
        $response->assertSee('Manufacturing');
        $response->assertSee('Furniture');
        $response->assertSee('Kiosks');
        $response->assertSee('Which sessions do you want to join?');
        $response->assertSee('ታህሳስ 23');
        $response->assertSee('ታህሳስ 24');
        $response->assertSee('ታህሳስ 25');
        $response->assertSee('ማታ 2–4 ሰዓት');
        $response->assertDontSee('[ADD DURATION]');
        $response->assertSee('images/clients/taha.jpg');
        $response->assertSee('images/clients/kiosk.jpg');
        $response->assertSee('images/clients/rama.png');
        $response->assertDontSee('Screenshot slot');
        $response->assertSee('What software is, and how a business owner uses it');
        $response->assertSee('How to get free software for your business, manage price, and use it');
        $response->assertSee('Build your company website with AI, step by step');
        $response->assertDontSee('[SESSION 3 TITLE]');
        $response->assertSee('Import Export');
        $response->assertSee('Electronics');
        $response->assertSee('Accessories');
        $response->assertSee('Add your business');
        $response->assertDontSee('Biggest pain');
        $response->assertDontSee('Team size');
        $response->assertDontSee('Budget range');
    }

    public function test_written_business_type_is_stored(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('Write your business')
            ->assertDontSee('name="business_type_other"', false);

        $response = $this->post(route('training.register'), [
            'name' => 'Sara Bekele',
            'phone' => '+251911000002',
            'email' => 'sara@example.com',
            'business_type' => 'Pharmacy',
            'sessions' => ['choose-software'],
        ]);

        $response->assertRedirect(route('home').'#register');
        $this->assertSame('Pharmacy', TrainingRegistration::query()->value('business_type'));
    }

    public function test_admin_can_add_a_business_type_to_the_list(): void
    {
        SiteSetting::query()->create([
            'group' => 'training',
            'key' => 'training_extra_business_types',
            'value' => "Pharmacy\nConstruction",
            'type' => 'textarea',
            'label' => 'Extra business types',
        ]);
        SiteSettings::forget();

        $this->get('/')
            ->assertOk()
            ->assertSee('Pharmacy')
            ->assertSee('Construction')
            ->assertSee('Add your business');
    }

    public function test_registration_stores_selected_session_ids(): void
    {
        $response = $this->post(route('training.register'), [
            'name' => 'Abel Bekele',
            'phone' => '+251911000001',
            'email' => 'abel@example.com',
            'business_type' => 'Manufacturing',
            'sessions' => ['choose-software', 'website-stock'],
            'claims_stock_gift' => '1',
            'source' => 'form',
        ]);

        $response->assertRedirect(route('home').'#register');

        $registration = TrainingRegistration::query()->first();
        $this->assertNotNull($registration);
        $this->assertSame(['choose-software', 'website-stock'], $registration->sessions);
        $this->assertSame('Manufacturing', $registration->business_type);
        $this->assertTrue($registration->claims_stock_gift);
        $this->assertSame(1, TrainingRegistration::giftClaimCount());
    }

    public function test_past_session_cannot_be_selected(): void
    {
        Carbon::setTestNow(Carbon::parse('2027-01-03T12:00:00+03:00'));

        $response = $this->from(route('home'))->post(route('training.register'), [
            'name' => 'Abel Bekele',
            'phone' => '+251911000001',
            'email' => 'abel@example.com',
            'business_type' => 'Import Export',
            'sessions' => ['choose-software'],
        ]);

        $response->assertRedirect(route('home').'#register');
        $response->assertSessionHasErrors('sessions.0');
        $this->assertSame(0, TrainingRegistration::query()->count());

        Carbon::setTestNow();
    }

    public function test_calendar_download_is_available_for_a_dated_session(): void
    {
        $response = $this->get(route('training.ics', 'choose-software'));

        $response->assertOk();
        $response->assertHeader('content-type', 'text/calendar; charset=utf-8');
        $response->assertSee('BEGIN:VCALENDAR', false);
        $response->assertSee('SUMMARY:', false);
        $response->assertSee('DTSTART:20270101T170000Z', false);
        $response->assertSee('DTEND:20270101T190000Z', false);
    }

    public function test_reminder_email_sends_only_inside_the_day_before_a_session(): void
    {
        Mail::fake();

        $registration = TrainingRegistration::query()->create([
            'name' => 'Abel Bekele',
            'phone' => '+251911000001',
            'email' => 'abel@example.com',
            'business_type' => 'Retail',
            'sessions' => ['choose-software'],
            'claims_stock_gift' => false,
        ]);

        Carbon::setTestNow(Carbon::parse('2026-12-18T09:00:00+03:00'));
        $this->artisan('training:send-reminders')->assertSuccessful();
        Mail::assertNothingSent();

        Carbon::setTestNow(Carbon::parse('2027-01-01T10:00:00+03:00'));
        $this->artisan('training:send-reminders')->assertSuccessful();
        Mail::assertSent(SessionReminderMail::class, function (SessionReminderMail $mail) use ($registration) {
            return $mail->hasTo($registration->email)
                && $mail->session['id'] === 'choose-software';
        });

        Mail::fake();
        $this->artisan('training:send-reminders')->assertSuccessful();
        Mail::assertNothingSent();

        Carbon::setTestNow();
    }

    public function test_admin_can_export_registrations(): void
    {
        $admin = User::factory()->create();

        TrainingRegistration::query()->create([
            'name' => 'Abel Bekele',
            'phone' => '+251911000001',
            'email' => 'abel@example.com',
            'business_type' => 'Kiosk',
            'sessions' => ['website-stock'],
            'claims_stock_gift' => true,
        ]);

        $csv = $this->actingAs($admin)->get(route('training.export'));
        $csv->assertOk();
        $this->assertStringContainsString('Abel Bekele', $csv->streamedContent());

        $this->actingAs($admin)
            ->get(route('training.telegram-export'))
            ->assertOk()
            ->assertSee('Phone: +251911000001');

        auth()->logout();

        $this->get(route('training.export'))->assertForbidden();
    }

    public function test_admin_registration_list_renders(): void
    {
        $admin = User::factory()->create();

        TrainingRegistration::query()->create([
            'name' => 'Sara Bekele',
            'phone' => '+251911223344',
            'email' => 'sara@example.com',
            'business_type' => 'Furniture',
            'sessions' => ['company-website'],
            'claims_stock_gift' => false,
            'source' => 'quiz',
        ]);

        config(['app.env' => 'local']);

        $this->actingAs($admin)
            ->get('/admin/training-registrations')
            ->assertOk()
            ->assertSee('Registrations by business type')
            ->assertSee('Furniture')
            ->assertSee('Build your company website with AI, step by step');
    }
}
