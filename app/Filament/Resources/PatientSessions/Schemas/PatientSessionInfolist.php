<?php

declare(strict_types=1);

namespace App\Filament\Resources\PatientSessions\Schemas;

use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class PatientSessionInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Session')
                    ->columns(3)
                    ->components([
                        TextEntry::make('patient.full_name')
                            ->label('Patient'),
                        TextEntry::make('doctor.full_name')
                            ->label('Doctor')
                            ->placeholder('Unassigned'),
                        TextEntry::make('status')
                            ->badge(),
                        TextEntry::make('scheduled_for')
                            ->dateTime()
                            ->placeholder('Walk-in'),
                        TextEntry::make('started_at')
                            ->dateTime()
                            ->placeholder('N/A'),
                        TextEntry::make('completed_at')
                            ->dateTime()
                            ->placeholder('Draft'),
                    ]),
                Section::make('Before Notes')
                    ->components([
                        TextEntry::make('before_notes')
                            ->placeholder('No notes')
                            ->prose(),
                    ]),
                Section::make('After Notes')
                    ->components([
                        TextEntry::make('after_notes')
                            ->placeholder('No notes')
                            ->prose(),
                    ]),
            ]);
    }
}
