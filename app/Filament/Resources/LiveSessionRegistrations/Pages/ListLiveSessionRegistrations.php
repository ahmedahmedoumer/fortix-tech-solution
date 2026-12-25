<?php

namespace App\Filament\Resources\LiveSessionRegistrations\Pages;

use App\Filament\Resources\LiveSessionRegistrations\LiveSessionRegistrationResource;
use App\Filament\Widgets\LiveSessionStats;
use App\Models\LiveSessionRegistration;
use Filament\Actions\Action;
use Filament\Resources\Pages\ListRecords;
use Filament\Schemas\Components\Tabs\Tab;
use Illuminate\Database\Eloquent\Builder;

class ListLiveSessionRegistrations extends ListRecords
{
    protected static string $resource = LiveSessionRegistrationResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Action::make('exportXlsx')
                ->label('Export Excel')
                ->url(route('live-session.export', 'xlsx')),
            Action::make('exportCsv')
                ->label('Export CSV')
                ->url(route('live-session.export', 'csv')),
        ];
    }

    protected function getHeaderWidgets(): array
    {
        return [LiveSessionStats::class];
    }

    /**
     * @return array<string, Tab>
     */
    public function getTabs(): array
    {
        $tabs = ['all' => Tab::make('All')];

        foreach (LiveSessionRegistration::STATUSES as $status => $label) {
            $tabs[$status] = Tab::make($label)
                ->modifyQueryUsing(fn (Builder $query) => $query->where('status', $status));
        }

        return $tabs;
    }
}
