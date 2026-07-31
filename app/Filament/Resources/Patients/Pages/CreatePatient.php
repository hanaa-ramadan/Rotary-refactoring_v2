<?php

namespace App\Filament\Resources\Patients\Pages;

use App\Filament\Resources\Patients\PatientResource;
use Filament\Resources\Pages\CreateRecord;
use Filament\Support\Enums\Alignment;

class CreatePatient extends CreateRecord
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

    public function getFormActionsAlignment(): string | Alignment
    {
        return Alignment::Center;
    }
}
