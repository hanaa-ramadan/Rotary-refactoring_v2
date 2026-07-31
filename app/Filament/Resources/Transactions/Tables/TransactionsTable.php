<?php

declare(strict_types=1);

namespace App\Filament\Resources\Transactions\Tables;

use App\Support\Money;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class TransactionsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('occurred_at', 'desc')
            ->columns([
                TextColumn::make('occurred_at')
                    ->dateTime()
                    ->sortable(),
                TextColumn::make('patient.full_name')
                    ->label('Patient')
                    ->searchable(),
                TextColumn::make('type')
                    ->badge(),
                TextColumn::make('source_type')
                    ->badge(),
                TextColumn::make('amount_minor')
                    ->label('Amount')
                    ->formatStateUsing(fn ($state): string => Money::format($state)),
                TextColumn::make('reference')
                    ->placeholder('N/A'),
            ])
            ->filters([
                //
            ])
            ->recordActions([
                ViewAction::make(),
            ]);
    }
}
