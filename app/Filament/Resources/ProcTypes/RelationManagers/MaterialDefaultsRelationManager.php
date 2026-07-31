<?php

declare(strict_types=1);

namespace App\Filament\Resources\ProcTypes\RelationManagers;

use Filament\Actions\CreateAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class MaterialDefaultsRelationManager extends RelationManager
{
    protected static string $relationship = 'materialDefaults';

    protected static ?string $title = 'Suggested materials';

    public function form(Schema $schema): Schema
    {
        return $schema->components([
            Select::make('material_id')
                ->relationship('material', 'name')
                ->required()
                ->searchable()
                ->preload(),
            TextInput::make('quantity')
                ->numeric()
                ->required(),
            Textarea::make('notes')
                ->rows(3)
                ->columnSpanFull(),
        ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('material.name')
            ->columns([
                TextColumn::make('material.name')
                    ->label('Material'),
                TextColumn::make('quantity'),
                TextColumn::make('notes')
                    ->limit(30)
                    ->placeholder('N/A'),
            ])
            ->headerActions([
                CreateAction::make(),
            ])
            ->recordActions([
                EditAction::make(),
                DeleteAction::make(),
            ]);
    }
}
