<?php

declare(strict_types=1);

namespace App\Filament\Resources\Doctors\RelationManagers;

use App\Filament\Resources\PatientSessions\PatientSessionResource;
use App\Models\PatientSession;
use Filament\Actions\Action;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class SessionsRelationManager extends RelationManager
{
    protected static string $relationship = 'sessions';

    protected static ?string $title = 'Sessions';

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('id')
            ->columns([
                TextColumn::make('id')
                    ->label('Session'),
                TextColumn::make('patient.full_name')
                    ->label('Patient'),
                TextColumn::make('status')
                    ->badge(),
                TextColumn::make('completed_at')
                    ->dateTime()
                    ->placeholder('Draft'),
            ])
            ->recordActions([
                Action::make('open')
                    ->icon('heroicon-o-eye')
                    ->url(fn (PatientSession $record): string => PatientSessionResource::getUrl('view', ['record' => $record])),
            ]);
    }
}
