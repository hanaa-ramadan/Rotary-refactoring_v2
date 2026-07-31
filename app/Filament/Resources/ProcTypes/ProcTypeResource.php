<?php

declare(strict_types=1);

namespace App\Filament\Resources\ProcTypes;

use App\Filament\Resources\ProcTypes\Pages\CreateProcType;
use App\Filament\Resources\ProcTypes\Pages\EditProcType;
use App\Filament\Resources\ProcTypes\Pages\ListProcTypes;
use App\Filament\Resources\ProcTypes\Pages\ViewProcType;
use App\Filament\Resources\ProcTypes\RelationManagers\MaterialDefaultsRelationManager;
use App\Filament\Resources\ProcTypes\Schemas\ProcTypeForm;
use App\Filament\Resources\ProcTypes\Schemas\ProcTypeInfolist;
use App\Filament\Resources\ProcTypes\Tables\ProcTypesTable;
use App\Models\ProcType;
use App\Support\FeatureFlags;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Table;
use UnitEnum;

class ProcTypeResource extends Resource
{
    protected static ?string $model = ProcType::class;

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-wrench-screwdriver';

    protected static string|UnitEnum|null $navigationGroup = 'Clinical';

    protected static ?string $recordTitleAttribute = 'name';

    protected static bool $isGloballySearchable = true;

    public static function form(Schema $schema): Schema
    {
        return ProcTypeForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return ProcTypeInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return ProcTypesTable::configure($table);
    }

    public static function getGloballySearchableAttributes(): array
    {
        return ['name', 'code', 'description'];
    }

    public static function getRelations(): array
    {
        if (! app(FeatureFlags::class)->inventoryEnabled()) {
            return [];
        }

        return [
            MaterialDefaultsRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListProcTypes::route('/'),
            'create' => CreateProcType::route('/create'),
            'view' => ViewProcType::route('/{record}'),
            'edit' => EditProcType::route('/{record}/edit'),
        ];
    }
}
