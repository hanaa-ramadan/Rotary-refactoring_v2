<?php

declare(strict_types=1);

namespace App\Filament\Resources\Transactions\Schemas;

use App\Enums\TransactionSource;
use App\Enums\TransactionType;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class TransactionForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Manual Ledger Entry')
                    ->columns(2)
                    ->components([
                        Select::make('patient_id')
                            ->relationship('patient', 'full_name')
                            ->required()
                            ->searchable()
                            ->preload(),
                        Select::make('patient_session_id')
                            ->relationship('session', 'id')
                            ->searchable()
                            ->preload()
                            ->placeholder('No session'),
                        Select::make('type')
                            ->options(TransactionType::options())
                            ->default(TransactionType::Credit->value)
                            ->required(),
                        Select::make('source_type')
                            ->options(TransactionSource::manualOptions())
                            ->default(TransactionSource::Payment->value)
                            ->required(),
                        TextInput::make('amount_minor')
                            ->label('Amount')
                            ->numeric()
                            ->prefix('USD')
                            ->required(),
                        DateTimePicker::make('occurred_at')
                            ->default(now())
                            ->required(),
                        TextInput::make('reference')
                            ->maxLength(255)
                            ->columnSpanFull(),
                        Textarea::make('notes')
                            ->rows(5)
                            ->columnSpanFull(),
                    ]),
            ]);
    }
}