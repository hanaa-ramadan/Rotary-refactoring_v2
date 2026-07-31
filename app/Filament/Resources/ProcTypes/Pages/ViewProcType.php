<?php

namespace App\Filament\Resources\ProcTypes\Pages;

use App\Filament\Resources\ProcTypes\ProcTypeResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewProcType extends ViewRecord
{
    protected static string $resource = ProcTypeResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
        ];
    }
}
