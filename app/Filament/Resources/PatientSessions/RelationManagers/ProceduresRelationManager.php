<?php

declare(strict_types=1);

namespace App\Filament\Resources\PatientSessions\RelationManagers;

use App\Filament\Forms\Components\OdontogramField;
use App\Models\Procedure;
use App\Models\ProcType;
use App\Services\ToothNamingService;
use App\Support\FeatureFlags;
use App\Support\Money;
use Filament\Actions\CreateAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Placeholder;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class ProceduresRelationManager extends RelationManager
{
    protected static string $relationship = 'procedures';

    protected static ?string $title = 'Procedures';

    public function form(Schema $schema): Schema
    {
        return $schema->components([
            Select::make('proc_type_id')
                ->relationship('procType', 'name')
                ->required()
                ->searchable()
                ->preload()
                ->live()
                ->afterStateUpdated(function ($state, Set $set): void {
                    $procedureType = ProcType::query()->find($state);

                    if (! $procedureType) {
                        return;
                    }

                    $set('default_fee_minor', $procedureType->default_fee_minor);
                    $set('charged_amount_minor', $procedureType->default_fee_minor);
                }),
            Select::make('doctor_id')
                ->relationship('doctor', 'full_name')
                ->searchable()
                ->preload()
                ->default(fn (): ?int => $this->getOwnerRecord()->doctor_id),
            DateTimePicker::make('performed_at')
                ->default(now()),
            OdontogramField::make('tooth_id')
                ->patient(fn () => $this->getOwnerRecord()->patient)
                ->required()
                ->columnSpanFull(),
            TextInput::make('default_fee_minor')
                ->label('Catalog fee')
                ->numeric()
                ->prefix('USD')
                ->disabled()
                ->dehydrated(),
            TextInput::make('charged_amount_minor')
                ->label('Charged fee')
                ->numeric()
                ->prefix('USD')
                ->required(),
            Textarea::make('price_override_reason')
                ->rows(3)
                ->columnSpanFull(),
            Textarea::make('notes')
                ->rows(4)
                ->columnSpanFull(),
            Placeholder::make('material_suggestions')
                ->hidden(fn (): bool => ! app(FeatureFlags::class)->inventoryEnabled())
                ->content(function (Get $get): string {
                    $procTypeId = $get->integer('proc_type_id', true);

                    if (! $procTypeId) {
                        return 'Choose a procedure type to review suggested material defaults.';
                    }

                    $procType = ProcType::query()->with('materialDefaults.material')->find($procTypeId);

                    if (! $procType || $procType->materialDefaults->isEmpty()) {
                        return 'No suggested materials are configured for this procedure type.';
                    }

                    return $procType->materialDefaults
                        ->map(fn ($item): string => sprintf('%s (%s %s)', $item->material?->name ?? 'Unknown', $item->quantity, $item->material?->unit ?? 'unit'))
                        ->implode(', ');
                })
                ->columnSpanFull(),
            Repeater::make('materialUsages')
                ->relationship()
                ->hidden(fn (): bool => ! app(FeatureFlags::class)->inventoryEnabled())
                ->schema([
                    Select::make('material_id')
                        ->relationship('material', 'name')
                        ->required()
                        ->searchable()
                        ->preload(),
                    TextInput::make('quantity')
                        ->numeric()
                        ->required(),
                    Textarea::make('notes')
                        ->rows(2)
                        ->columnSpanFull(),
                ])
                ->defaultItems(0)
                ->columnSpanFull(),
        ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('id')
            ->columns([
                TextColumn::make('procType.name')
                    ->label('Procedure')
                    ->searchable(),
                TextColumn::make('tooth.internal_code')
                    ->label('Tooth')
                    ->state(fn (Procedure $record): ?string => $record->tooth ? app(ToothNamingService::class)->label($record->tooth) : null)
                    ->description(fn (Procedure $record): ?string => $record->tooth ? app(ToothNamingService::class)->secondaryLabel($record->tooth) : null),
                TextColumn::make('doctor.full_name')
                    ->label('Doctor')
                    ->placeholder('Session doctor'),
                TextColumn::make('charged_amount_minor')
                    ->label('Fee')
                    ->formatStateUsing(fn ($state): string => Money::format($state)),
                IconColumn::make('is_price_overridden')
                    ->label('Override')
                    ->boolean(),
            ])
            ->headerActions([
                CreateAction::make()
                    ->disabled(fn (): bool => $this->getOwnerRecord()->isCompleted())
                    ->mutateDataUsing(fn (array $data): array => $data + ['patient_session_id' => $this->getOwnerRecord()->getKey()]),
            ])
            ->recordActions([
                EditAction::make()
                    ->disabled(fn (): bool => $this->getOwnerRecord()->isCompleted()),
                DeleteAction::make()
                    ->disabled(fn (): bool => $this->getOwnerRecord()->isCompleted()),
            ]);
    }
}
