<?php

declare(strict_types=1);

namespace App\Filament\Resources\Doctors\Schemas;

use Filament\Infolists\Components\ViewEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class DoctorInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                // ─────────────────────────────────────────────
                // بطاقة بروفايل الطبيب الرئيسية (هيدر فخم)
                // ─────────────────────────────────────────────
                Section::make()
                    ->columnSpanFull()
                    ->components([
                        ViewEntry::make('profile_header')
                            ->label('')
                            ->columnSpanFull()
                            ->view('filament.infolists.doctor-profile-header')
                            ->state(fn ($record) => $record),
                    ]),

                // ─────────────────────────────────────────────
                // قسم الإحصائيات الشهرية (لوحة البيانات التحليلية)
                // ─────────────────────────────────────────────
                Section::make('Monthly Statistics')
                    ->columnSpanFull()
                    ->components([
                        ViewEntry::make('monthly_stats')
                            ->label('')
                            ->columnSpanFull()
                            ->view('filament.infolists.doctor-monthly-stats')
                            ->state(fn ($record) => $record->getMonthlyAppointmentsCount()),
                    ]),
            ]);
    }
}