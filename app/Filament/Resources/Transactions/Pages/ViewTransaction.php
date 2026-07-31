<?php

declare(strict_types=1);

namespace App\Filament\Resources\Transactions\Pages;

use App\Enums\TransactionSource;
use App\Enums\TransactionType;
use App\Filament\Resources\Transactions\TransactionResource;
use App\Models\Transaction;
use Filament\Actions\Action;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\ViewRecord;
use Illuminate\Support\Facades\Auth;

class ViewTransaction extends ViewRecord
{
    protected static string $resource = TransactionResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Action::make('reverse')
                ->icon('heroicon-o-arrow-uturn-left')
                ->color('danger')
                ->requiresConfirmation()
                ->visible(fn (): bool => $this->record->reversal_of_id === null && $this->record->reversalEntries()->doesntExist())
                ->action(function (): void {
                    Transaction::create([
                        'patient_id' => $this->record->patient_id,
                        'patient_session_id' => $this->record->patient_session_id,
                        'type' => $this->record->type === TransactionType::Debit ? TransactionType::Credit : TransactionType::Debit,
                        'source_type' => TransactionSource::Reversal,
                        'source_id' => $this->record->getKey(),
                        'amount_minor' => $this->record->amount_minor,
                        'occurred_at' => now(),
                        'reference' => 'REV-'.$this->record->getKey(),
                        'notes' => 'Reversal of transaction #'.$this->record->getKey(),
                        'reversal_of_id' => $this->record->getKey(),
                        'created_by' => Auth::id(),
                    ]);

                    Notification::make()
                        ->success()
                        ->title('Reversal transaction created.')
                        ->send();
                }),
        ];
    }
}
