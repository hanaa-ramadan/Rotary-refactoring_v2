<?php

declare(strict_types=1);

namespace App\Filament\Resources\Materials\Schemas;

use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class MaterialForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Inventory Item')
                    ->columns(3)
                    ->components([
                        TextInput::make('sku')
                            ->maxLength(255),
                        TextInput::make('name')
                            ->required()
                            ->maxLength(255),
                        TextInput::make('unit')
                            ->required()
                            ->maxLength(32),
                        TextInput::make('current_quantity')
                            ->numeric()
                            ->required(),
                        TextInput::make('reorder_threshold')
                            ->numeric()
                            ->required(),
                        Toggle::make('is_active')
                            ->default(true),
                        Textarea::make('notes')
                            ->rows(5)
                            ->columnSpanFull(),
                    ]),
            ]);
    }
}
