<?php

declare(strict_types=1);

namespace App\Filament\Resources\ProcTypes\Schemas;

use App\Support\Money;
use Filament\Infolists\Components\IconEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class ProcTypeInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Procedure Type')
                    ->columns(3)
                    ->components([
                        TextEntry::make('code'),
                        TextEntry::make('name'),
                        TextEntry::make('default_fee_minor')
                            ->label('Default fee')
                            ->formatStateUsing(fn ($state): string => Money::format($state)),
                        IconEntry::make('is_active')
                            ->boolean(),
                        TextEntry::make('created_at')
                            ->dateTime(),
                        TextEntry::make('updated_at')
                            ->dateTime(),
                    ]),
                Section::make('Description')
                    ->components([
                        TextEntry::make('description')
                            ->placeholder('No description')
                            ->prose(),
                    ]),
            ]);
    }
}
