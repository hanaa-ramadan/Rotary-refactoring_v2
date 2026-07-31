<?php

declare(strict_types=1);

namespace App\Filament\Resources\Drugs;

use App\Filament\Resources\Drugs\Pages\CreateDrug;
use App\Filament\Resources\Drugs\Pages\EditDrug;
use App\Filament\Resources\Drugs\Pages\ListDrugs;
use App\Models\Drug;
use BackedEnum;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;
use UnitEnum;

class DrugResource extends Resource
{
    protected static ?string $model = Drug::class;

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-beaker';

    protected static string|UnitEnum|null $navigationGroup = 'System';

    public static function getNavigationLabel(): string
    {
        return __('dental.nav_drugs');
    }

    protected static ?int $navigationSort = 10;

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('name')
                ->label('Drug Name (EN) / اسم الدواء بالإنجليزية')
                ->required()
                ->maxLength(255),

            TextInput::make('name_ar')
                ->label('Drug Name (AR) / اسم الدواء بالعربية')
                ->maxLength(255),

            Select::make('category')
                ->label('Category / الفئة')
                ->options([
                    'Antibiotic'    => 'Antibiotic / مضاد حيوي',
                    'Analgesic'     => 'Analgesic / مسكن',
                    'Anti-inflammatory' => 'Anti-inflammatory / مضاد التهاب',
                    'Antifungal'    => 'Antifungal / مضاد فطريات',
                    'Antiseptic'    => 'Antiseptic / مطهر',
                    'Anesthetic'    => 'Anesthetic / مخدر',
                    'Vitamin'       => 'Vitamin / فيتامين',
                    'Other'         => 'Other / أخرى',
                ])
                ->searchable()
                ->nullable(),

            Toggle::make('is_active')
                ->label('Active / مفعّل')
                ->default(true),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('name')
            ->columns([
                TextColumn::make('name')
                    ->label('Drug Name / اسم الدواء')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('name_ar')
                    ->label('Arabic Name / الاسم العربي')
                    ->searchable()
                    ->placeholder('—'),

                TextColumn::make('category')
                    ->label('Category / الفئة')
                    ->badge()
                    ->color('info')
                    ->placeholder('—'),

                IconColumn::make('is_active')
                    ->label('Active / مفعّل')
                    ->boolean(),
            ])
            ->filters([
                TernaryFilter::make('is_active')
                    ->label('Active / مفعّل'),
            ])
            ->recordActions([
                \Filament\Actions\EditAction::make(),
                \Filament\Actions\DeleteAction::make(),
            ])
            ->toolbarActions([
                \Filament\Actions\BulkActionGroup::make([
                    \Filament\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index'  => ListDrugs::route('/'),
            'create' => CreateDrug::route('/create'),
            'edit'   => EditDrug::route('/{record}/edit'),
        ];
    }
}
