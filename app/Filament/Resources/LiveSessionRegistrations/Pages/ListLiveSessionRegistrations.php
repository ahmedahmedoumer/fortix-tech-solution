<?php

namespace App\Filament\Resources\LiveSessionRegistrations\Pages;

use App\Filament\Resources\LiveSessionRegistrations\LiveSessionRegistrationResource;
use Filament\Actions\Action;
use Filament\Resources\Pages\ListRecords;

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
}
