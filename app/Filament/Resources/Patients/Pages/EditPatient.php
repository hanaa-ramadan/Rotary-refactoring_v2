<?php

namespace App\Filament\Resources\Patients\Pages;

use App\Filament\Resources\Patients\PatientResource;
use Filament\Actions\DeleteAction;
use Filament\Actions\ViewAction;
use Filament\Resources\Pages\EditRecord;
use Filament\Support\Enums\Alignment;

class EditPatient extends EditRecord
{
    protected static string $resource = PatientResource::class;

    public function getMaxContentWidth(): \Filament\Support\Enums\Width | string | null
    {
        return \Filament\Support\Enums\Width::FiveExtraLarge;
    }

    public function getHeading(): string | \Illuminate\Contracts\Support\Htmlable
    {
        return new \Illuminate\Support\HtmlString(
            '<style>
                .fi-header { flex-direction: column !important; align-items: center !important; }
                .fi-header-actions-ctn { justify-content: center !important; width: 100% !important; margin-top: 1rem !important; }
            </style>' . parent::getHeading()
        );
    }

    protected function getHeaderActions(): array
    {
        return [
            \Filament\Actions\Action::make('book_appointment')
                ->label('حجز موعد')
                ->icon('heroicon-o-calendar-days')
                ->color('primary')
                ->url(fn ($record) => \App\Filament\Resources\Appointments\AppointmentResource::getUrl('create', ['patient' => $record->id])),
            ViewAction::make(),
            DeleteAction::make(),
        ];
    }

    public function getFormActionsAlignment(): string | Alignment
    {
        return Alignment::Center;
    }

    public function getHeaderActionsAlignment(): ?Alignment
    {
        return Alignment::Center;
    }
}
