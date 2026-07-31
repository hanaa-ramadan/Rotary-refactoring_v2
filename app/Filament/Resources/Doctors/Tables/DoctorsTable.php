<?php

declare(strict_types=1);

namespace App\Filament\Resources\Doctors\Tables;

use Filament\Support\Enums\FontWeight;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;

class DoctorsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('full_name')
            ->deferLoading() // تسريع تحميل الصفحة من خلال تأخير تحميل البيانات
            ->striped() // إضافة خطوط ملونة بالتبادل بين الصفوف لتسهيل القراءة
            ->columns([
                // صورة الطبيب التفاعلية مع دعم الصورة التلقائية بالألوان الأساسية للمشروع
                ImageColumn::make('avatar')
                    ->label(__('Photo'))
                    ->circular()
                    ->defaultImageUrl(fn ($record) => 'https://ui-avatars.com/api/?name=' . urlencode($record->full_name) . '&color=1D63B8&background=E6F0FA'),

                // الاسم الكامل مع إظهار البريد الإلكتروني أسفله كـ Description (لتوفير مساحة أفقية مذهلة)
                TextColumn::make('full_name')
                    ->label(__('Name'))
                    ->searchable()
                    ->sortable()
                    ->weight(FontWeight::Bold)
                    ->description(fn ($record): ?string => $record->user?->email),

                // عرض التخصص كبطاقة ملونة (Badge) ليعطي مظهرًا عصريًا
                TextColumn::make('specialty')
                    ->label(__('Specialty'))
                    ->placeholder(__('General practice'))
                    ->searchable()
                    ->badge()
                    ->color('info'),

                // كم مريض يعالج بالشهر كـ Badge بلون نجاح أخضر عالي الوضوح
                TextColumn::make('appointments_count')
                    ->label(__('Patients/Month'))
                    ->counts(['appointments' => function ($query) {
                        $query->whereMonth('starts_at', now()->month)
                              ->whereYear('starts_at', now()->year);
                    }])
                    ->badge()
                    ->color('success')
                    ->alignCenter(),

                // رقم الترخيص مع ميزة النسخ بنقرة واحدة
                TextColumn::make('license_number')
                    ->label(__('License Number'))
                    ->placeholder('N/A')
                    ->copyable()
                    ->copyMessage(__('License number copied'))
                    ->searchable(),

                // رقم الهاتف مع أيقونة وإمكانية الاتصال مباشرة عند النقر عليه
                TextColumn::make('phone')
                    ->label(__('Phone'))
                    ->placeholder('N/A')
                    ->icon('heroicon-m-phone')
                    ->url(fn (?string $state): ?string => $state ? "tel:{$state}" : null)
                    ->color('primary'),

                // استخدام ToggleColumn بدلاً من IconColumn لتفعيل وتعطيل الطبيب مباشرة من الجدول دون دخول صفحة التعديل
                ToggleColumn::make('is_active')
                    ->label(__('Status')),
            ])
            ->filters([
                // إضافة فلتر ذكي لتصفية الأطباء (نشط / غير نشط / الكل)
                TernaryFilter::make('is_active')
                    ->label(__('Active Status'))
                    ->placeholder(__('All Statuses'))
                    ->trueLabel(__('Active Only'))
                    ->falseLabel(__('Inactive Only')),
            ])
            ->actions([
                // وضع العمليات داخل عمود مخصص في الجدول
                ViewAction::make(),
                EditAction::make(),
            ])
            ->bulkActions([
                // تعديل المسمى من toolbarActions الخاطئة إلى bulkActions الصحيحة
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}