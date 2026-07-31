<?php

declare(strict_types=1);

namespace App\Filament\Resources\Patients\Tables;

use App\Support\Money;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\CreateAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class PatientsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('full_name')
            ->columns([
                TextColumn::make('full_name')
                    ->searchable()
                    ->sortable()
                    ->label('المريض'),
                TextColumn::make('record_number')
                    ->label('الملف')
                    ->searchable()
                    ->placeholder('تلقائي'),
                TextColumn::make('phone')
                    ->searchable()
                    ->placeholder('N/A')
                    ->label('الهاتف'),
                TextColumn::make('chart_preference')
                    ->badge()
                    ->label('نوع الملف'),
                TextColumn::make('active_teeth_count')
                    ->label('الأسنان'),
                TextColumn::make('ledger_balance_minor')
                    ->label('الرصيد')
                    ->formatStateUsing(fn ($state): string => Money::format($state))
                    ->sortable(),
                TextColumn::make('updated_at')
                    ->since()
                    ->label('آخر تحديث'),
            ])
            ->filters([
                //
            ])
            ->recordUrl(fn ($record): string => \App\Filament\Pages\PatientPage::getUrl(['patient' => $record->id]))
            ->recordActions([
                Action::make('export')
                    ->icon('heroicon-o-printer')
                    ->url(fn ($record): string => route('patients.export', $record))
                    ->openUrlInNewTab()
                    ->label('طباعة التقرير'),
                Action::make('view')
                    ->label('عرض')
                    ->icon('heroicon-o-eye')
                    ->url(fn ($record): string => \App\Filament\Pages\PatientPage::getUrl(['patient' => $record->id])),
                EditAction::make()
                    ->label('تعديل'),
            ])
            ->toolbarActions([
                CreateAction::make()
                    ->label('إضافة مريض جديد')
                    ->icon('heroicon-o-plus'),
                BulkActionGroup::make([
                    DeleteBulkAction::make()
                        ->label('حذف المحدد'),
                ]),
            ])
            // ✨ تحسينات الحالة الفارغة
            ->emptyStateHeading('لا توجد بيانات مرضى')
            ->emptyStateDescription('ابدأ برفع أول مريض إلى النظام لعرض البيانات هنا')
            ->emptyStateIcon('heroicon-o-user-plus');
    }
}