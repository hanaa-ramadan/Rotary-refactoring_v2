<?php

declare(strict_types=1);

namespace App\Filament\Resources\PatientSessions\Schemas;

use App\Enums\SessionStatus;
use App\Models\PatientSession;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class PatientSessionForm
{
    public static function configure(Schema $schema): Schema
    {
        $isLocked = fn (?PatientSession $record): bool => $record?->isCompleted() ?? false;

        return $schema
            ->components([
                Section::make('Session')
                    ->columns(2)
                    ->components([
                        Select::make('patient_id')
                            ->relationship('patient', 'full_name')
                            ->required()
                            ->searchable()
                            ->preload()
                            ->disabled($isLocked),
                        Select::make('doctor_id')
                            ->relationship('doctor', 'full_name')
                            ->searchable()
                            ->preload()
                            ->disabled($isLocked),
                        Select::make('status')
                            ->options(SessionStatus::options())
                            ->default(SessionStatus::Draft->value)
                            ->required()
                            ->disabled($isLocked),
                        DateTimePicker::make('scheduled_for')
                            ->disabled($isLocked),
                        DateTimePicker::make('started_at')
                            ->disabled($isLocked),
                        DateTimePicker::make('completed_at')
                            ->disabled(),
                        Textarea::make('before_notes')
                            ->rows(5)
                            ->columnSpanFull()
                            ->disabled($isLocked),
                        Textarea::make('after_notes')
                            ->rows(5)
                            ->columnSpanFull()
                            ->disabled($isLocked),
                    ]),
            ]);
    }
}
