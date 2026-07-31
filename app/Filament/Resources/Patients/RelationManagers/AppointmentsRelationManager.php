<?php

declare(strict_types=1);

namespace App\Filament\Resources\Patients\RelationManagers;

use App\Enums\AppointmentStatus;
use Filament\Actions\CreateAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\BadgeColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class AppointmentsRelationManager extends RelationManager
{
    protected static string $relationship = 'appointments';
    protected static ?string $title = '📅 جدول المواعيد';

    public function isReadOnly(): bool
    {
        return false;
    }

    public function form(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('title')->label('عنوان الموعد')->required(),
            Select::make('doctor_id')->label('الطبيب')->relationship('doctor', 'full_name')->required()->searchable(),
            DateTimePicker::make('starts_at')->label('البداية')->required(),
            DateTimePicker::make('ends_at')->label('النهاية')->required(),
            Select::make('status')->label('الحالة')->options(AppointmentStatus::options()),
            Textarea::make('notes')->label('ملاحظات')->rows(3),
        ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('title')
            ->columns([
                TextColumn::make('title')->label('الموعد')->searchable(),
                TextColumn::make('doctor.full_name')->label('الطبيب'),
                TextColumn::make('starts_at')->label('التاريخ والوقت')->dateTime('Y-m-d H:i'),
                BadgeColumn::make('status')->label('الحالة'),
            ])
            ->headerActions([
                CreateAction::make()
                    ->label('➕ إضافة موعد جديد')
                    ->icon('heroicon-o-plus')
                    ->color('success'),
            ])
            ->actions([
                EditAction::make()->label('تعديل'),
                DeleteAction::make()->label('حذف'),
            ]);
    }
}