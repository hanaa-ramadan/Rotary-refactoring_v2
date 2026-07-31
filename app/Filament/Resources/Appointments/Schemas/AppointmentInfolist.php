<?php

declare(strict_types=1);

namespace App\Filament\Resources\Appointments\Schemas;

use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class AppointmentInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Appointment')
                    ->columns(2)
                    ->components([
                        TextEntry::make('title'),
                        TextEntry::make('status')
                            ->badge(),
                        TextEntry::make('patient.full_name')
                            ->label('Patient'),
                        TextEntry::make('doctor.full_name')
                            ->label('Doctor'),
                        TextEntry::make('starts_at')
                            ->dateTime(),
                        TextEntry::make('ends_at')
                            ->dateTime(),
                    ]),
                Section::make('Notes')
                    ->components([
                        TextEntry::make('notes')
                            ->placeholder('No notes')
                            ->prose(),
                    ]),
            ]);
    }
}
