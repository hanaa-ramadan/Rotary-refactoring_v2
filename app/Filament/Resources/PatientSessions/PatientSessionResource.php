<?php

declare(strict_types=1);

namespace App\Filament\Resources\PatientSessions;

use App\Filament\Resources\PatientSessions\Pages\CreatePatientSession;
use App\Filament\Resources\PatientSessions\Pages\EditPatientSession;
use App\Filament\Resources\PatientSessions\Pages\ListPatientSessions;
use App\Filament\Resources\PatientSessions\Pages\ViewPatientSession;
use App\Filament\Resources\PatientSessions\RelationManagers\AttachmentsRelationManager;
use App\Filament\Resources\PatientSessions\RelationManagers\ProceduresRelationManager;
use App\Filament\Resources\PatientSessions\Schemas\PatientSessionForm;
use App\Filament\Resources\PatientSessions\Schemas\PatientSessionInfolist;
use App\Filament\Resources\PatientSessions\Tables\PatientSessionsTable;
use App\Models\PatientSession;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Table;
use UnitEnum;

class PatientSessionResource extends Resource
{
    protected static ?string $model = PatientSession::class;

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-clipboard-document-check';

    protected static string|UnitEnum|null $navigationGroup = 'Clinical';

    protected static bool $isGloballySearchable = true;

    public static function form(Schema $schema): Schema
    {
        return PatientSessionForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return PatientSessionInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return PatientSessionsTable::configure($table);
    }

    public static function getGloballySearchableAttributes(): array
    {
        return ['patient.full_name', 'doctor.full_name', 'before_notes', 'after_notes'];
    }

    public static function getRelations(): array
    {
        return [
            ProceduresRelationManager::class,
            AttachmentsRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListPatientSessions::route('/'),
            'create' => CreatePatientSession::route('/create'),
            'view' => ViewPatientSession::route('/{record}'),
            'edit' => EditPatientSession::route('/{record}/edit'),
        ];
    }
}
