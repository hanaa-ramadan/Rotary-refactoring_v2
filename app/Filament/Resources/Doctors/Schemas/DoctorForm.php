<?php

declare(strict_types=1);

namespace App\Filament\Resources\Doctors\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Placeholder;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class DoctorForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([

                // ──────────────────────────────────────────────
                // القسم الأول: الصورة الشخصية للطبيب (محور الصفحة)
                // ──────────────────────────────────────────────
                Section::make()
                    ->columns(1)
                    ->extraAttributes(['style' => 'text-align: center;'])
                    ->components([
                        FileUpload::make('avatar')
                            ->image()
                            ->avatar()
                            ->label(__('Profile Photo'))
                            ->disk('public')
                            ->directory('doctor-avatars')
                            ->imagePreviewHeight('120')
                            ->panelAspectRatio('1:1')
                            ->columnSpanFull(),
                    ]),

                // ──────────────────────────────────────────────
                // القسم الثاني: المعلومات الأساسية للطبيب
                // ──────────────────────────────────────────────
                Section::make(__('Basic Information'))
                    ->description(__('The doctor\'s core professional details.'))
                    ->icon('heroicon-o-user')
                    ->columns(2)
                    ->components([
                        TextInput::make('full_name')
                            ->label(__('Full Name'))
                            ->required()
                            ->maxLength(255)
                            ->placeholder('e.g. Dr. Ahmed Al-Rashid'),

                        TextInput::make('specialty')
                            ->label(__('Specialty'))
                            ->maxLength(255)
                            ->placeholder('e.g. Orthodontics')
                            ->datalist([
                                'General Dentistry',
                                'Orthodontics',
                                'Oral Surgery',
                                'Periodontics',
                                'Endodontics',
                                'Pediatric Dentistry',
                                'Prosthodontics',
                                'Oral Medicine',
                            ]),

                        TextInput::make('license_number')
                            ->label(__('License Number'))
                            ->unique(ignoreRecord: true)
                            ->maxLength(255)
                            ->placeholder('e.g. 12345')
                            ->prefixIcon('heroicon-o-identification'),

                        Select::make('user_id')
                            ->label(__('Linked Login Account'))
                            ->relationship('user', 'email')
                            ->searchable()
                            ->preload()
                            ->placeholder(__('No login account linked'))
                            ->prefixIcon('heroicon-o-key'),
                    ]),

                // ──────────────────────────────────────────────
                // القسم الثالث: معلومات التواصل
                // ──────────────────────────────────────────────
                Section::make(__('Contact Information'))
                    ->description(__('Phone and email details for reaching the doctor.'))
                    ->icon('heroicon-o-phone')
                    ->columns(2)
                    ->components([
                        TextInput::make('phone')
                            ->label(__('Phone Number'))
                            ->tel()
                            ->placeholder('+963 xxx xxx xxx')
                            ->prefixIcon('heroicon-o-phone'),

                        TextInput::make('email')
                            ->label(__('Email Address'))
                            ->email()
                            ->placeholder('doctor@clinic.com')
                            ->prefixIcon('heroicon-o-envelope'),
                    ]),

                // ──────────────────────────────────────────────
                // القسم الرابع: إعدادات الحساب والملاحظات
                // ──────────────────────────────────────────────
                Section::make(__('Settings & Notes'))
                    ->description(__('Account status and additional notes.'))
                    ->icon('heroicon-o-cog-6-tooth')
                    ->columns(2)
                    ->components([
                        Toggle::make('is_active')
                            ->label(__('Active Status'))
                            ->helperText(__('Inactive doctors cannot be assigned to new appointments.'))
                            ->default(true)
                            ->onColor('success')
                            ->offColor('danger')
                            ->inline(false),

                        Textarea::make('notes')
                            ->label(__('Internal Notes'))
                            ->rows(4)
                            ->placeholder(__('Any additional notes about this doctor...'))
                            ->columnSpanFull(),
                    ]),
            ]);
    }
}
