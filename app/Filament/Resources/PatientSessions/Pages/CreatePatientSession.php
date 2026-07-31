<?php

namespace App\Filament\Resources\PatientSessions\Pages;

use App\Filament\Resources\PatientSessions\PatientSessionResource;
use Filament\Resources\Pages\CreateRecord;

class CreatePatientSession extends CreateRecord
{
    protected static string $resource = PatientSessionResource::class;
}
