<?php

declare(strict_types=1);

namespace App\Filament\Resources\Materials\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class MaterialsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('name')
            ->columns([
                TextColumn::make('sku')
                    ->searchable()
                    ->placeholder('N/A'),
                TextColumn::make('name')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('unit'),
                TextColumn::make('current_quantity')
                    ->sortable(),
                TextColumn::make('reorder_threshold')
                    ->label('Reorder at'),
                TextColumn::make('stock_status')
                    ->badge(),
                IconColumn::make('is_active')
                    ->boolean(),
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
