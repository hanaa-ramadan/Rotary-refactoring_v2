<?php

declare(strict_types=1);

namespace App\Filament\Resources\Materials\Schemas;

use Filament\Infolists\Components\IconEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class MaterialInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Inventory Item')
                    ->columns(3)
                    ->components([
                        TextEntry::make('sku')
                            ->placeholder('N/A'),
                        TextEntry::make('name'),
                        TextEntry::make('unit'),
                        TextEntry::make('current_quantity'),
                        TextEntry::make('reorder_threshold'),
                        TextEntry::make('stock_status')
                            ->badge(),
                        IconEntry::make('is_active')
                            ->boolean(),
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
