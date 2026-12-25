<?php

namespace App\Filament\Resources\LiveSessionRegistrations\Tables;

use App\Models\LiveSessionRegistration;
use App\Support\LiveSession;
use Filament\Actions\Action;
use Filament\Actions\ActionGroup;
use Filament\Actions\BulkAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Select;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\SelectColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Collection;

class LiveSessionRegistrationsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('full_name')
                    ->label('Name')
                    ->description(fn (LiveSessionRegistration $record) => $record->business_name)
                    ->searchable(['full_name', 'business_name'])
                    ->sortable(),
                TextColumn::make('phone')->searchable()->copyable(),
                TextColumn::make('business_type')
                    ->label('Business')
                    ->badge()
                    ->state(fn (LiveSessionRegistration $record) => $record->businessTypeLabel()),
                TextColumn::make('interest')
                    ->label('Needs most')
                    ->state(fn (LiveSessionRegistration $record) => $record->interestLabel() ?: '-')
                    ->description(fn (LiveSessionRegistration $record) => $record->learning_goal)
                    ->wrap(),
                SelectColumn::make('status')
                    ->options(LiveSessionRegistration::STATUSES)
                    ->selectablePlaceholder(false)
                    ->sortable(),
                TextColumn::make('notes')->limit(40)->placeholder('-')->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('email')->searchable()->placeholder('-')->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('telegram')->prefix('@')->searchable()->placeholder('-')->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('session_key')->label('Session')->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('created_at')->label('Registered')->dateTime('M j, H:i', timezone: 'Africa/Addis_Ababa')->sortable(),
            ])
            ->filters([
                SelectFilter::make('business_type')->label('Business')->options(self::businessTypes()),
                SelectFilter::make('interest')->label('Needs most')->options(self::interests()),
                SelectFilter::make('session_key')
                    ->label('Session')
                    ->options(fn () => LiveSessionRegistration::query()->distinct()->pluck('session_key', 'session_key')->all()),
            ])
            ->defaultSort('created_at', 'desc')
            ->recordActions([
                Action::make('call')
                    ->icon(Heroicon::OutlinedPhone)
                    ->url(fn (LiveSessionRegistration $record) => 'tel:'.$record->phone),
                ActionGroup::make([
                    EditAction::make()->label('Details and notes')->slideOver(),
                    Action::make('whatsapp')
                        ->label('Open in WhatsApp')
                        ->icon(Heroicon::OutlinedChatBubbleLeftRight)
                        ->url(fn (LiveSessionRegistration $record) => 'https://wa.me/'.ltrim($record->phone, '+'))
                        ->openUrlInNewTab(),
                    Action::make('telegram')
                        ->label('Open in Telegram')
                        ->icon(Heroicon::OutlinedPaperAirplane)
                        ->visible(fn (LiveSessionRegistration $record) => filled($record->telegram))
                        ->url(fn (LiveSessionRegistration $record) => 'https://t.me/'.$record->telegram)
                        ->openUrlInNewTab(),
                    DeleteAction::make(),
                ]),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    BulkAction::make('setStatus')
                        ->label('Change status')
                        ->icon(Heroicon::OutlinedCheckCircle)
                        ->schema([
                            Select::make('status')->options(LiveSessionRegistration::STATUSES)->required(),
                        ])
                        ->action(fn (Collection $records, array $data) => $records->each->update(['status' => $data['status']]))
                        ->deselectRecordsAfterCompletion(),
                    DeleteBulkAction::make(),
                ]),
            ]);
    }

    /**
     * @return array<string, string>
     */
    public static function businessTypes(): array
    {
        return array_map(fn (array $label) => $label['en'], LiveSession::businessTypes());
    }

    /**
     * @return array<string, string>
     */
    public static function interests(): array
    {
        return array_map(fn (array $label) => $label['en'], config('live_session.form.interests'));
    }
}
