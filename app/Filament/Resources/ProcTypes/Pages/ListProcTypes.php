<?php

namespace App\Filament\Resources\ProcTypes\Pages;

use App\Filament\Resources\ProcTypes\ProcTypeResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListProcTypes extends ListRecords
{
    protected static string $resource = ProcTypeResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
