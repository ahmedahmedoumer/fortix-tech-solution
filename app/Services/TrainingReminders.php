<?php

namespace App\Services;

use App\Mail\SessionReminderMail;
use App\Models\TrainingRegistration;
use App\Models\TrainingReminder;
use App\Support\TrainingCatalog;
use Illuminate\Support\Facades\Mail;

class TrainingReminders
{
    public function sendDue(): int
    {
        $sent = 0;

        foreach (TrainingCatalog::sessions() as $session) {
            if (($session['is_upcoming'] ?? false) !== true) {
                continue;
            }

            if ($session['starts_at']->greaterThan(now()->addHours(24))) {
                continue;
            }

            $registrations = TrainingRegistration::query()
                ->whereJsonContains('sessions', $session['id'])
                ->whereNotNull('email')
                ->where('email', '!=', '')
                ->get();

            foreach ($registrations as $registration) {
                $alreadySent = TrainingReminder::query()
                    ->where('training_registration_id', $registration->id)
                    ->where('session_id', $session['id'])
                    ->exists();

                if ($alreadySent) {
                    continue;
                }

                Mail::to($registration->email)->send(new SessionReminderMail($registration, $session));

                TrainingReminder::query()->create([
                    'training_registration_id' => $registration->id,
                    'session_id' => $session['id'],
                    'sent_at' => now(),
                ]);

                $sent++;
            }
        }

        return $sent;
    }
}
