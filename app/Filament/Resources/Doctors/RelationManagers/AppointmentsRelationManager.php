<?php

declare(strict_types=1);

namespace App\Filament\Resources\Doctors\RelationManagers;

use App\Filament\Resources\Appointments\AppointmentResource;
use App\Models\Appointment;
use Filament\Actions\Action;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class AppointmentsRelationManager extends RelationManager
{
    protected static string $relationship = 'appointments';

    protected static ?string $title = 'Appointments';

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('title')
            ->columns([
                TextColumn::make('title'),
                TextColumn::make('patient.full_name')
                    ->label('Patient'),
                TextColumn::make('starts_at')
                    ->dateTime(),
                TextColumn::make('status')
                    ->badge(),
            ])
            ->recordActions([
                Action::make('open')
                    ->icon('heroicon-o-eye')
                    ->url(fn (Appointment $record): string => AppointmentResource::getUrl('view', ['record' => $record])),
            ]);
    }
}
