<?php

namespace App\Filament\Resources\PatientSessions\Pages;

use App\Filament\Resources\PatientSessions\PatientSessionResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListPatientSessions extends ListRecords
{
    protected static string $resource = PatientSessionResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
