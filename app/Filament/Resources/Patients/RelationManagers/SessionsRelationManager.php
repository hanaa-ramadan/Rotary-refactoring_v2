<?php

declare(strict_types=1);

namespace App\Filament\Resources\Patients\RelationManagers;

use App\Enums\SessionStatus;
use App\Filament\Resources\PatientSessions\PatientSessionResource;
use App\Models\PatientSession;
use App\Services\CompleteSessionService;
use Filament\Actions\Action;
use Filament\Actions\CreateAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Notifications\Notification;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class SessionsRelationManager extends RelationManager
{
    protected static string $relationship = 'sessions';

    protected static ?string $title = 'Sessions';

    public function isReadOnly(): bool
    {
        return false;
    }

    public function form(Schema $schema): Schema
    {
        return $schema->components([
            Select::make('doctor_id')
                ->relationship('doctor', 'full_name')
                ->searchable()
                ->preload(),
            Select::make('status')
                ->options(SessionStatus::options())
                ->default(SessionStatus::Draft->value)
                ->required(),
            DateTimePicker::make('scheduled_for'),
            DateTimePicker::make('started_at'),
            Textarea::make('before_notes')
                ->rows(3)
                ->columnSpanFull(),
            Textarea::make('after_notes')
                ->rows(3)
                ->columnSpanFull(),
        ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('id')
            ->columns([
                TextColumn::make('id')
                    ->label('Session')
                    ->sortable(),
                TextColumn::make('doctor.full_name')
                    ->label('Doctor')
                    ->placeholder('Unassigned'),
                TextColumn::make('status')
                    ->badge(),
                TextColumn::make('procedures.procType.name')
                    ->label('Procedures')
                    ->badge()
                    ->color('info')
                    ->placeholder('No procedures'),
                TextColumn::make('scheduled_for')
                    ->dateTime()
                    ->placeholder('Walk-in'),
                TextColumn::make('completed_at')
                    ->dateTime()
                    ->placeholder('Draft'),
            ])
            ->headerActions([
                CreateAction::make()
                    ->mutateDataUsing(fn (array $data): array => $data + ['patient_id' => $this->getOwnerRecord()->getKey()]),
            ])
            ->recordActions([
                Action::make('view')
                    ->icon('heroicon-o-eye')
                    ->url(fn (PatientSession $record): string => PatientSessionResource::getUrl('view', ['record' => $record])),
                EditAction::make(),
                Action::make('complete')
                    ->label('Complete')
                    ->icon('heroicon-o-check-badge')
                    ->color('success')
                    ->requiresConfirmation()
                    ->visible(fn (PatientSession $record): bool => $record->status !== SessionStatus::Completed && $record->status !== SessionStatus::Cancelled)
                    ->action(function (PatientSession $record): void {
                        app(CompleteSessionService::class)->complete($record);

                        Notification::make()
                            ->success()
                            ->title('Session completed and ledger updated.')
                            ->send();
                    }),
                Action::make('set_draft')
                    ->label('Set Draft')
                    ->icon('heroicon-o-pencil')
                    ->visible(fn (PatientSession $record): bool => $record->status !== SessionStatus::Draft)
                    ->action(fn (PatientSession $record) => $record->update(['status' => SessionStatus::Draft->value])),
                Action::make('set_in_progress')
                    ->label('In Progress')
                    ->icon('heroicon-o-play')
                    ->visible(fn (PatientSession $record): bool => $record->status === SessionStatus::Draft)
                    ->action(fn (PatientSession $record) => $record->update(['status' => SessionStatus::InProgress->value, 'started_at' => now()])),
                Action::make('set_completed')
                    ->label('Complete')
                    ->icon('heroicon-o-check')
                    ->visible(fn (PatientSession $record): bool => $record->status === SessionStatus::InProgress)
                    ->action(fn (PatientSession $record) => $record->update(['status' => SessionStatus::Completed->value, 'completed_at' => now()])),
            ]);
    }
}
