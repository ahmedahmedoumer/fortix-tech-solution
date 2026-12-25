<?php

namespace App\Http\Controllers;

use App\Mail\LiveSessionConfirmationMail;
use App\Models\LiveSessionRegistration;
use App\Support\LiveSession;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use OpenSpout\Common\Entity\Row;
use OpenSpout\Writer\CSV\Writer as CsvWriter;
use OpenSpout\Writer\XLSX\Writer as XlsxWriter;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class LiveSessionRegistrationController extends Controller
{
    /**
     * Error messages are keys of config('live_session.errors'), because the
     * page shows them in the language chosen in the browser.
     */
    public function store(Request $request): RedirectResponse
    {
        if (! LiveSession::registrationOpen()) {
            return self::backToForm('closed');
        }

        // Honeypot. A real person who somehow fills it gets a message, not a false success.
        if (filled($request->input('fax_number'))) {
            return self::backToForm('failed');
        }

        $rawPhone = trim((string) $request->string('phone'));
        $telegram = preg_replace('~^(?:https?://)?(?:t\.me/|@)~i', '', trim((string) $request->string('telegram')));

        $validator = Validator::make([
            ...$request->only(['full_name', 'business_type', 'business_name', 'interest', 'email', 'learning_goal', 'consent']),
            'phone' => $rawPhone === '' ? null : (LiveSession::normalizePhone($rawPhone) ?? false),
            'telegram' => $telegram ?: null,
        ], [
            'full_name' => ['required', 'string', 'min:2', 'max:120'],
            'phone' => ['required', 'string'],
            'business_type' => ['required', 'string', Rule::in(array_keys(LiveSession::businessTypes()))],
            'business_name' => ['nullable', 'string', 'max:120'],
            'interest' => ['nullable', 'string', Rule::in(array_keys(config('live_session.form.interests')))],
            'email' => ['nullable', 'email', 'max:160'],
            'telegram' => ['nullable', 'regex:/^[A-Za-z][A-Za-z0-9_]{3,31}$/'],
            'learning_goal' => ['nullable', 'string', 'max:200'],
            'consent' => ['accepted'],
        ], [
            'full_name.*' => 'name_required',
            'phone.required' => 'phone_required',
            'phone.string' => 'phone_invalid',
            'business_type.*' => 'business_type_required',
            'business_name.*' => 'goal_long',
            'interest.*' => 'failed',
            'email.*' => 'email_invalid',
            'telegram.*' => 'telegram_invalid',
            'learning_goal.*' => 'goal_long',
            'consent.*' => 'consent_required',
        ]);

        if ($validator->fails()) {
            return redirect()->to(LiveSession::shareUrl())->withErrors($validator)->withInput();
        }

        $data = $validator->validated();

        $registration = LiveSessionRegistration::query()->firstOrCreate(
            ['session_key' => LiveSession::id(), 'phone' => $data['phone']],
            [
                'full_name' => trim($data['full_name']),
                'business_type' => $data['business_type'],
                'business_name' => $data['business_name'] ?? null,
                'interest' => $data['interest'] ?? null,
                'email' => $data['email'] ?? null,
                'telegram' => $data['telegram'] ?? null,
                'learning_goal' => $data['learning_goal'] ?? null,
                'locale' => $request->input('locale') === 'am' ? 'am' : 'en',
                'consented_at' => now(),
            ]
        );

        if ($registration->wasRecentlyCreated && $registration->email) {
            // Sent after the response, so a slow mail server never delays the visitor.
            defer(fn () => rescue(fn () => Mail::to($registration->email)->send(new LiveSessionConfirmationMail($registration))));
        }

        $request->session()->put('live_session_registered', [
            'id' => LiveSession::id(),
            'already' => ! $registration->wasRecentlyCreated,
            // What this visitor typed, never a stored name: someone else may have used the phone number.
            'name' => $data['full_name'],
        ]);

        return redirect()->to(LiveSession::shareUrl());
    }

    public static function backToForm(string $error): RedirectResponse
    {
        return redirect()->to(LiveSession::shareUrl())->withErrors(['form' => $error])->withInput(request()->except('_token'));
    }

    public function ics()
    {
        abort_unless(LiveSession::enabled() && LiveSession::startsAt(), 404);

        return response(LiveSession::ics(), 200, [
            'Content-Type' => 'text/calendar; charset=utf-8',
            'Content-Disposition' => 'attachment; filename="fortix-live-session.ics"',
        ]);
    }

    public function export(string $format): BinaryFileResponse
    {
        abort_unless(auth()->check(), 403);

        $path = tempnam(sys_get_temp_dir(), 'live-session-');
        $writer = $format === 'xlsx' ? new XlsxWriter : new CsvWriter;
        $writer->openToFile($path);
        $writer->addRow(Row::fromValues([
            'ID', 'Session', 'Full name', 'Phone', 'Business type', 'Business name', 'Needs most', 'Problem to solve', 'Email', 'Telegram', 'Status', 'Notes', 'Language', 'Registered at',
        ]));

        foreach (LiveSessionRegistration::query()->lazyById(500) as $row) {
            $writer->addRow(Row::fromValues([
                $row->id,
                $row->session_key,
                self::safeCell($row->full_name),
                // Spaces keep Excel from turning the number into 2.51912E+11.
                preg_replace('/^(\+251)(\d{2})(\d{3})(\d{4})$/', '$1 $2 $3 $4', $row->phone),
                self::safeCell($row->businessTypeLabel()),
                self::safeCell($row->business_name),
                $row->interestLabel(),
                self::safeCell($row->learning_goal),
                self::safeCell($row->email),
                $row->telegram ? 't.me/'.$row->telegram : '',
                LiveSessionRegistration::STATUSES[$row->status] ?? $row->status,
                self::safeCell($row->notes),
                $row->locale,
                $row->created_at->timezone('Africa/Addis_Ababa')->format('Y-m-d H:i'),
            ]));
        }

        $writer->close();

        return response()
            ->download($path, 'live-session-registrations.'.$format)
            ->deleteFileAfterSend();
    }

    /**
     * Stops text typed by a visitor from running as a spreadsheet formula.
     */
    private static function safeCell(?string $value): string
    {
        $value = (string) $value;

        return preg_match('/^[=+\-@\t\r]/', $value) ? "'".$value : $value;
    }
}
