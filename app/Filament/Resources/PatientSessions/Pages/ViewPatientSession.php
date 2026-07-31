<?php

declare(strict_types=1);

namespace App\Filament\Resources\PatientSessions\Pages;

use App\Enums\SessionStatus;
use App\Filament\Resources\PatientSessions\PatientSessionResource;
use App\Services\CompleteSessionService;
use Filament\Actions\Action;
use Filament\Actions\EditAction;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\ViewRecord;

class ViewPatientSession extends ViewRecord
{
    protected static string $resource = PatientSessionResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Action::make('complete')
                ->icon('heroicon-o-check-badge')
                ->color('success')
                ->requiresConfirmation()
                ->visible(fn (): bool => $this->record->status !== SessionStatus::Completed)
                ->action(function (): void {
                    app(CompleteSessionService::class)->complete($this->record);

                    Notification::make()
                        ->success()
                        ->title('Session completed and ledger posted.')
                        ->send();

                    $this->redirect(static::getResource()::getUrl('view', ['record' => $this->record]));
                }),
            EditAction::make()
                ->visible(fn (): bool => ! $this->record->isCompleted()),
        ];
    }
}
