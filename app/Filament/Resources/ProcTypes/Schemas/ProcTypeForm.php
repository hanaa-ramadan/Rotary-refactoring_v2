<?php

declare(strict_types=1);

namespace App\Filament\Resources\ProcTypes\Schemas;

use App\Support\Money;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class ProcTypeForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Procedure Type')
                    ->columns(2)
                    ->components([
                        TextInput::make('code')
                            ->required()
                            ->maxLength(100),
                        TextInput::make('name')
                            ->required()
                            ->maxLength(255),
TextInput::make('default_fee_minor')
                                    ->label('Default fee')
                                    ->numeric()
                                    ->prefix('USD')
                                    ->required(),
                        Toggle::make('is_active')
                            ->default(true),
                        Textarea::make('description')
                            ->rows(5)
                            ->columnSpanFull(),
                    ]),
            ]);
    }
}
