<?php

namespace App\Filament\Resources\ProcTypes\Pages;

use App\Filament\Resources\ProcTypes\ProcTypeResource;
use Filament\Actions\DeleteAction;
use Filament\Actions\ViewAction;
use Filament\Resources\Pages\EditRecord;

class EditProcType extends EditRecord
{
    protected static string $resource = ProcTypeResource::class;

    protected function getHeaderActions(): array
    {
        return [
            ViewAction::make(),
            DeleteAction::make(),
        ];
    }
}
