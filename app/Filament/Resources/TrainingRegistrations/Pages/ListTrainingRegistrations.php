<?php

namespace App\Filament\Resources\TrainingRegistrations\Pages;

use App\Filament\Resources\TrainingRegistrations\TrainingRegistrationResource;
use App\Filament\Widgets\TrainingRegistrationOverview;
use App\Services\TrainingReminders;
use Filament\Actions\Action;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\ListRecords;

class ListTrainingRegistrations extends ListRecords
{
    protected static string $resource = TrainingRegistrationResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Action::make('exportCsv')
                ->label('Export CSV')
                ->url(route('training.export'))
                ->openUrlInNewTab(),
            Action::make('exportTelegram')
                ->label('Telegram export')
                ->url(route('training.telegram-export'))
                ->openUrlInNewTab(),
            Action::make('sendReminders')
                ->label('Send reminders (24h)')
                ->requiresConfirmation()
                ->modalDescription('Email everyone registered for a session that starts within 24 hours. Each person receives one email per session.')
                ->action(function (TrainingReminders $reminders) {
                    $sent = $reminders->sendDue();

                    Notification::make()
                        ->title("Sent {$sent} reminder email(s).")
                        ->success()
                        ->send();
                }),
        ];
    }

    protected function getHeaderWidgets(): array
    {
        return [
            TrainingRegistrationOverview::class,
        ];
    }

    public function getHeaderWidgetsColumns(): int|array
    {
        return 1;
    }
}
