<?php

namespace App\Filament\Widgets;

use App\Models\LiveSessionRegistration;
use App\Support\LiveSession;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use Illuminate\Database\Eloquent\Builder;

class LiveSessionStats extends StatsOverviewWidget
{
    protected static ?int $sort = -1;

    protected ?string $heading = 'Free session registrations';

    protected function getStats(): array
    {
        $session = fn (): Builder => LiveSessionRegistration::query()->where('session_key', LiveSession::id());
        $today = now('Africa/Addis_Ababa')->startOfDay()->utc();
        $date = LiveSession::dateLabel();

        return [
            Stat::make('Registered', $session()->count())
                ->description($session()->where('created_at', '>=', $today)->count().' today'),
            Stat::make('Not contacted yet', $session()->where('status', 'new')->count())
                ->description('Call these people first'),
            Stat::make('Most common business', $this->top($session(), 'business_type')?->businessTypeLabel() ?? '-')
                ->description('Needs most: '.($this->top($session(), 'interest')?->interestLabel() ?? '-')),
            Stat::make('Session', $date ? LiveSession::startsAt()->format('M j, g:i A') : 'No date yet')
                ->description($date ? LiveSession::timeLabel()['am'] : 'Set it in Session settings'),
        ];
    }

    private function top(Builder $query, string $column): ?LiveSessionRegistration
    {
        return $query->select($column)
            ->whereNotNull($column)
            ->groupBy($column)
            ->orderByRaw('count(*) desc')
            ->first();
    }
}
