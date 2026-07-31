<?php

declare(strict_types=1);

namespace App\Filament\Resources\Patients\Schemas;

use App\Enums\DentitionType;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class PatientForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(1)
            ->components([
                \Filament\Schemas\Components\Grid::make(['default' => 1, 'lg' => 2])
                    ->components([
                        Section::make('بيانات المريض الأساسية')
                            ->icon('heroicon-o-user')
                            ->columnSpan(['default' => 1, 'lg' => 1])
                            ->columns(1)
                            ->components([
                                TextInput::make('full_name')
                                    ->label('الاسم الكامل')
                                    ->required()
                                    ->maxLength(255)
                                    ->placeholder('أدخل اسم المريض كاملاً'),
                                
                                TextInput::make('record_number')
                                    ->label('رقم الملف')
                                    ->maxLength(50)
                                    ->placeholder('تلقائي'),
                                
                                Select::make('chart_preference')
                                    ->label('نوع الملف')
                                    ->options(DentitionType::options())
                                    ->default(DentitionType::Permanent->value)
                                    ->required(),
                            ]),

                        Section::make('البيانات الشخصية')
                            ->icon('heroicon-o-identification')
                            ->columnSpan(['default' => 1, 'lg' => 1])
                            ->columns(1)
                            ->components([
                                DatePicker::make('birth_date')
                                    ->label('تاريخ الميلاد')
                                    ->placeholder('اختر التاريخ'),
                                
                                Select::make('gender')
                                    ->label('الجنس')
                                    ->options([
                                        'male' => 'ذكر',
                                        'female' => 'أنثى',
                                    ])
                                    ->placeholder('اختر الجنس'),
                                
                                Select::make('blood_type')
                                    ->label('فئة الدم')
                                    ->options([
                                        'A+' => 'A+',
                                        'A-' => 'A-',
                                        'B+' => 'B+',
                                        'B-' => 'B-',
                                        'AB+' => 'AB+',
                                        'AB-' => 'AB-',
                                        'O+' => 'O+',
                                        'O-' => 'O-',
                                    ])
                                    ->native(false)
                                    ->placeholder('اختر فئة الدم'),
                            ]),

                        Section::make('معلومات الاتصال')
                            ->icon('heroicon-o-phone')
                            ->columnSpan(['default' => 1, 'lg' => 1])
                            ->columns(2)
                            ->components([
                                TextInput::make('email')
                                    ->label('البريد الإلكتروني')
                                    ->email()
                                    ->maxLength(255)
                                    ->columnSpanFull()
                                    ->placeholder('example@email.com'),
                                
                                TextInput::make('phone')
                                    ->label('رقم الهاتف')
                                    ->tel()
                                    ->placeholder('+966 50 1234567'),
                                
                                TextInput::make('secondary_phone')
                                    ->label('هاتف بديل')
                                    ->tel()
                                    ->placeholder('اختياري'),
                                
                                TextInput::make('insurance')
                                    ->label('التأمين الصحي')
                                    ->maxLength(255)
                                    ->columnSpanFull()
                                    ->placeholder('اسم الشركة'),
                            ]),

                        Section::make('العنوان')
                            ->icon('heroicon-o-map-pin')
                            ->columnSpan(['default' => 1, 'lg' => 1])
                            ->components([
                                Textarea::make('address')
                                    ->label('العنوان الكامل')
                                    ->rows(8)
                                    ->columnSpanFull()
                                    ->placeholder('أدخل عنوان السكن الكامل'),
                            ]),

                        Section::make('الملاحظات الطبية')
                            ->icon('heroicon-o-document-text')
                            ->columnSpanFull()
                            ->components([
                                Textarea::make('notes')
                                    ->label('ملاحظات وتاريخ طبي')
                                    ->rows(6)
                                    ->columnSpanFull()
                                    ->placeholder('أضف أي ملاحظات طبية أو تاريخ صحي للمريض...'),
                            ]),
                    ]),
            ]);
    }
}