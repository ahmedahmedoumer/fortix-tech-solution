<?php

namespace App\Filament\Widgets;

use App\Models\TrainingRegistration;
use App\Support\TrainingCatalog;
use Filament\Widgets\Widget;

class TrainingRegistrationOverview extends Widget
{
    protected static bool $isDiscovered = false;

    protected static bool $isLazy = false;

    protected int|string|array $columnSpan = 'full';

    protected string $view = 'filament.training-registration-overview';

    protected function getViewData(): array
    {
        $byType = TrainingRegistration::query()
            ->selectRaw('business_type, count(*) as total')
            ->groupBy('business_type')
            ->pluck('total', 'business_type');

        $bySession = [];

        foreach (TrainingCatalog::sessions() as $session) {
            $bySession[$session['title_en']] = TrainingRegistration::query()
                ->whereJsonContains('sessions', $session['id'])
                ->count();
        }

        return [
            'byType' => $byType,
            'bySession' => $bySession,
            'total' => TrainingRegistration::query()->count(),
        ];
    }
}
