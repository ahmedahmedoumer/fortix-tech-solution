<?php

namespace App\Console\Commands;

use App\Services\TrainingReminders;
use Illuminate\Console\Command;

class SendTrainingReminders extends Command
{
    protected $signature = 'training:send-reminders';

    protected $description = 'Email registrants 24 hours before each training session';

    public function handle(TrainingReminders $reminders): int
    {
        $sent = $reminders->sendDue();

        $this->info("Sent {$sent} training reminder email(s).");

        return self::SUCCESS;
    }
}
