<?php

declare(strict_types=1);

namespace App\Filament\Resources\PatientSessions\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class PatientSessionsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', 'desc')
            ->columns([
                TextColumn::make('id')
                    ->label('Session')
                    ->sortable(),
                TextColumn::make('patient.full_name')
                    ->label('Patient')
                    ->searchable(),
                TextColumn::make('doctor.full_name')
                    ->label('Doctor')
                    ->placeholder('Unassigned'),
                TextColumn::make('status')
                    ->badge(),
                TextColumn::make('procedures_count')
                    ->counts('procedures')
                    ->label('Procedures'),
                TextColumn::make('scheduled_for')
                    ->dateTime()
                    ->placeholder('Walk-in'),
                TextColumn::make('completed_at')
                    ->dateTime()
                    ->placeholder('Draft'),
            ])
            ->filters([
                //
            ])
            ->recordActions([
                ViewAction::make(),
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
