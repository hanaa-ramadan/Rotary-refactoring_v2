<?php

declare(strict_types=1);

namespace App\Filament\Resources\Patients\RelationManagers;

use App\Models\Drug;
use App\Models\Prescription;
use Filament\Actions\Action;
use Filament\Actions\CreateAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class PrescriptionsRelationManager extends RelationManager
{
    protected static string $relationship = 'prescriptions';

    public static function getTitle(\Illuminate\Database\Eloquent\Model $ownerRecord, string $pageClass): string
    {
        return '💊 ' . __('dental.nav_prescriptions');
    }

    public function isReadOnly(): bool
    {
        return false;
    }

    public function form(Schema $schema): Schema
    {
        return $schema->components([
            Select::make('doctor_id')
                ->relationship('doctor', 'full_name')
                ->searchable()
                ->preload()
                ->required()
                ->label('Doctor / الطبيب'),

            Select::make('patient_session_id')
                ->relationship('session', 'id')
                ->searchable()
                ->preload()
                ->nullable()
                ->label('Link to Session / ربط بجلسة (اختياري)'),

            Textarea::make('diagnosis')
                ->rows(2)
                ->columnSpanFull()
                ->label('Diagnosis / التشخيص')
                ->placeholder('Enter the diagnosis...'),

            Repeater::make('medications')
                ->label('Medications / الأدوية')
                ->columnSpanFull()
                ->schema([
                    Select::make('name')
                        ->label('Drug Name / اسم الدواء')
                        ->options(
                            Drug::where('is_active', true)
                                ->orderBy('name')
                                ->get()
                                ->mapWithKeys(fn (Drug $drug) => [
                                    $drug->name => $drug->name_ar
                                        ? "{$drug->name} / {$drug->name_ar}"
                                        : $drug->name,
                                ])
                        )
                        ->searchable()
                        ->required()
                        ->columnSpanFull(),

                    Select::make('dose')
                        ->label('Dose / الجرعة')
                        ->options([
                            '1 tablet'    => '1 tablet / قرص واحد',
                            '2 tablets'   => '2 tablets / قرصان',
                            '3 tablets'   => '3 tablets / 3 أقراص',
                            '1 capsule'   => '1 capsule / كبسولة واحدة',
                            '2 capsules'  => '2 capsules / كبسولتان',
                            '5ml'         => '5ml / 5 مل',
                            '10ml'        => '10ml / 10 مل',
                            '15ml'        => '15ml / 15 مل',
                            '1 sachet'    => '1 sachet / كيس واحد',
                            'As directed' => 'As directed / حسب التوجيه',
                        ])
                        ->searchable()
                        ->required(),

                    Select::make('frequency')
                        ->label('Frequency / التكرار')
                        ->options([
                            'Once daily'        => 'Once daily / مرة يومياً',
                            'Twice daily'       => 'Twice daily / مرتين يومياً',
                            'Three times daily'  => 'Three times daily / ثلاث مرات يومياً',
                            'Four times daily'   => 'Four times daily / أربع مرات يومياً',
                            'Every 6 hours'      => 'Every 6 hours / كل 6 ساعات',
                            'Every 8 hours'      => 'Every 8 hours / كل 8 ساعات',
                            'Every 12 hours'     => 'Every 12 hours / كل 12 ساعة',
                            'At night'           => 'At night / عند النوم',
                            'As needed'          => 'As needed / عند الحاجة',
                        ])
                        ->searchable()
                        ->required(),

                    Select::make('duration')
                        ->label('Duration / المدة')
                        ->options([
                            '3 days'       => '3 days / 3 أيام',
                            '5 days'       => '5 days / 5 أيام',
                            '7 days'       => '7 days / أسبوع',
                            '10 days'      => '10 days / 10 أيام',
                            '14 days'      => '14 days / أسبوعان',
                            '1 month'      => '1 month / شهر',
                            '2 months'     => '2 months / شهران',
                            'As directed'  => 'As directed / حسب التوجيه',
                        ])
                        ->searchable()
                        ->required(),

                    Textarea::make('instructions')
                        ->label('Instructions / تعليمات')
                        ->rows(2)
                        ->placeholder('e.g. Take after meals')
                        ->columnSpanFull(),
                ])
                ->columns(2)
                ->addActionLabel('+ Add Medication / إضافة دواء')
                ->minItems(1),

            Textarea::make('notes')
                ->rows(2)
                ->columnSpanFull()
                ->label('Notes / ملاحظات إضافية'),
        ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('id')
            ->defaultSort('created_at', 'desc')
            ->columns([
                TextColumn::make('doctor.full_name')
                    ->label('Doctor / الطبيب')
                    ->placeholder('Unassigned'),

                TextColumn::make('medications')
                    ->label('Medications / الأدوية')
                    ->formatStateUsing(fn ($state) => is_array($state) ? count($state) . ' drug(s)' : '0')
                    ->badge()
                    ->color('info'),

                TextColumn::make('diagnosis')
                    ->label('Diagnosis / التشخيص')
                    ->limit(35)
                    ->placeholder('—'),

                TextColumn::make('created_at')
                    ->label('Date / التاريخ')
                    ->date()
                    ->sortable(),
            ])
            ->headerActions([
                CreateAction::make()
                    ->mutateDataUsing(fn (array $data): array => $data + [
                        'patient_id' => $this->getOwnerRecord()->getKey(),
                    ]),
            ])
            ->recordActions([
                EditAction::make(),
                Action::make('print')
                    ->label('🖨️ Print')
                    ->icon('heroicon-o-printer')
                    ->color('success')
                    ->url(fn (Prescription $record): string => route('prescriptions.print', $record))
                    ->openUrlInNewTab(),
            ]);
    }
}
