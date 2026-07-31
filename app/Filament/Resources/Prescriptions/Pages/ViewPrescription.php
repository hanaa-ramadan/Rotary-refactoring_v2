<?php

declare(strict_types=1);

namespace App\Filament\Resources\Prescriptions\Pages;

use App\Filament\Resources\Prescriptions\PrescriptionResource;
use App\Models\Prescription;
use Filament\Actions\Action;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewPrescription extends ViewRecord
{
    protected static string $resource = PrescriptionResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
            Action::make('print')
                ->label('🖨️ Print PDF / طباعة الوصفة')
                ->icon('heroicon-o-printer')
                ->color('success')
                ->url(fn (): string => route('prescriptions.print', $this->record))
                ->openUrlInNewTab(),
        ];
    }
}
