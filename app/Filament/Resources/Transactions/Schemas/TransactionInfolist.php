<?php

declare(strict_types=1);

namespace App\Filament\Resources\Transactions\Schemas;

use App\Support\Money;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class TransactionInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Ledger Entry')
                    ->columns(3)
                    ->components([
                        TextEntry::make('patient.full_name')
                            ->label('Patient'),
                        TextEntry::make('type')
                            ->badge(),
                        TextEntry::make('source_type')
                            ->badge(),
                        TextEntry::make('amount_minor')
                            ->label('Amount')
                            ->formatStateUsing(fn ($state): string => Money::format($state)),
                        TextEntry::make('occurred_at')
                            ->dateTime(),
                        TextEntry::make('reference')
                            ->placeholder('N/A'),
                        TextEntry::make('session.id')
                            ->label('Session')
                            ->placeholder('None'),
                        TextEntry::make('createdBy.name')
                            ->label('Created by')
                            ->placeholder('System'),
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
