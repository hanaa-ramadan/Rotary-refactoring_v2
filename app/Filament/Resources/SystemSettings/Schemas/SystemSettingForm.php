<?php

declare(strict_types=1);

namespace App\Filament\Resources\SystemSettings\Schemas;

use App\Enums\ToothDisplaySystem;
use Filament\Forms\Components\Select;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class SystemSettingForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Dental Numbering')
                    ->description('Choose the clinic-wide default numbering system.')
                    ->components([
                        Select::make('tooth_display_system')
                            ->label('Default numbering system')
                            ->options(ToothDisplaySystem::options())
                            ->required()
                            ->native(false),
                    ]),
            ]);
    }
}
