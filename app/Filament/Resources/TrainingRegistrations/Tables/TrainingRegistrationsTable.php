<?php

namespace App\Filament\Resources\TrainingRegistrations\Tables;

use App\Support\TrainingCatalog;
use Filament\Actions\BulkAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;

class TrainingRegistrationsTable
{
    public static function configure(Table $table): Table
    {
        $sessionOptions = collect(config('training.sessions'))
            ->mapWithKeys(fn (array $session) => [$session['id'] => $session['title_en']])
            ->all();

        $businessTypes = collect(TrainingCatalog::businessTypes())
            ->reject(fn (string $type) => $type === 'Other')
            ->mapWithKeys(fn (string $type) => [$type => $type])
            ->all();

        return $table
            ->columns([
                TextColumn::make('name')->searchable()->sortable(),
                TextColumn::make('phone')->searchable(),
                TextColumn::make('email')->searchable(),
                TextColumn::make('business_type')->badge()->sortable(),
                TextColumn::make('sessions')
                    ->formatStateUsing(function ($state): string {
                        if (is_string($state)) {
                            return TrainingCatalog::titleFor($state);
                        }

                        $ids = is_array($state) ? $state : [];

                        return collect($ids)
                            ->map(fn (string $id) => TrainingCatalog::titleFor($id))
                            ->implode(', ');
                    })
                    ->wrap(),
                IconColumn::make('claims_stock_gift')->label('Gift')->boolean(),
                TextColumn::make('created_at')->dateTime()->sortable(),
            ])
            ->filters([
                SelectFilter::make('business_type')->options($businessTypes),
                SelectFilter::make('session')
                    ->label('Session')
                    ->options($sessionOptions)
                    ->query(function (Builder $query, array $data): void {
                        $value = $data['value'] ?? null;

                        if (filled($value)) {
                            $query->whereJsonContains('sessions', $value);
                        }
                    }),
            ])
            ->defaultSort('created_at', 'desc')
            ->recordActions([
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    BulkAction::make('exportTelegram')
                        ->label('Telegram export')
                        ->action(function (Collection $records) {
                            session(['telegram_export_ids' => $records->pluck('id')->all()]);

                            return redirect()->route('training.telegram-export');
                        }),
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
