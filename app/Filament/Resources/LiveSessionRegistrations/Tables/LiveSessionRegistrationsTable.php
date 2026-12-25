<?php

namespace App\Filament\Resources\LiveSessionRegistrations\Tables;

use App\Models\LiveSessionRegistration;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class LiveSessionRegistrationsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('full_name')->label('Name')->searchable()->sortable(),
                TextColumn::make('phone')->searchable()->copyable(),
                TextColumn::make('role')
                    ->label('I am a')
                    ->badge()
                    ->formatStateUsing(fn (LiveSessionRegistration $record) => $record->roleLabel()),
                TextColumn::make('telegram')->prefix('@')->searchable()->placeholder('-'),
                TextColumn::make('email')->searchable()->placeholder('-'),
                TextColumn::make('learning_goal')->label('Wants to learn')->wrap()->placeholder('-'),
                TextColumn::make('session_key')->label('Session')->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('created_at')->label('Registered')->dateTime(timezone: 'Africa/Addis_Ababa')->sortable(),
            ])
            ->filters([
                SelectFilter::make('role')
                    ->options(collect(config('live_session.form.roles'))->map(fn (array $role) => $role['en'])->all()),
                SelectFilter::make('session_key')
                    ->label('Session')
                    ->options(fn () => LiveSessionRegistration::query()->distinct()->pluck('session_key', 'session_key')->all()),
            ])
            ->defaultSort('created_at', 'desc')
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
