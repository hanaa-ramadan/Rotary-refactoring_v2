<?php

declare(strict_types=1);

namespace App\Providers\Filament;

use App\Filament\Pages\AppointmentsCalendar;
use App\Filament\Pages\PatientPage;
use App\Filament\Resources\Appointments\AppointmentResource;
use App\Filament\Resources\Doctors\DoctorResource;
use App\Filament\Resources\Drugs\DrugResource;
use App\Filament\Resources\Materials\MaterialResource;
use App\Filament\Resources\Patients\PatientResource;
use App\Filament\Resources\PatientSessions\PatientSessionResource;
use App\Filament\Resources\ProcTypes\ProcTypeResource;
use App\Filament\Resources\Prescriptions\PrescriptionResource;
use App\Filament\Resources\SystemSettings\SystemSettingResource;
use App\Filament\Resources\Transactions\TransactionResource;
use App\Http\Middleware\SetLocale;
use App\Support\FeatureFlags;
use BezhanSalleh\FilamentShield\FilamentShieldPlugin;
use Filament\Http\Middleware\Authenticate;
use Filament\Http\Middleware\AuthenticateSession;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
use App\Filament\Pages\Dashboard;
use Filament\Panel;
use Filament\PanelProvider;
use Filament\Support\Colors\Color;
use Filament\Support\Enums\Width;
use Filament\Support\Facades\FilamentView;
use Illuminate\Support\Facades\Blade;
use Filament\Widgets\AccountWidget;
use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken;
use Illuminate\Routing\Middleware\SubstituteBindings;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\View\Middleware\ShareErrorsFromSession;

class AdminPanelProvider extends PanelProvider
{
    public function boot(): void
    {
        FilamentView::registerRenderHook(
            'panels::head.end',
            fn (): string => Blade::render('@vite(["resources/css/app.css", "resources/js/app.js"])'),
        );

        FilamentView::registerRenderHook(
            'panels::body.start',
            fn (): string => Blade::render('
                @if(app()->getLocale() === \'ar\') 
                    <script>document.documentElement.dir = "rtl"; document.documentElement.lang = "ar";</script> 
                @endif
                <style>
                    /* تعديل المحددات لتعمل فقط عندما لا يكون الوضع الليلي نشطاً (تجنباً لضرب ألوان الـ Dark Mode) */
                    
                    /* 1. الخلفية العامة الحاضنة للتطبيق - سماوي ثلجي ناعم مريح للعين */
                    html:not(.dark) body, 
                    html:not(.dark) .fi-layout, 
                    html:not(.dark) .fi-main, 
                    html:not(.dark) .fi-main-ctn {
                        background-color: #E6F0FA !important;
                    }
                    
                    /* 2. تلوين القائمة الجانبية والشريط العلوي باللون الثلجي الفاتح جداً ليعطي انطباع النقاء */
                    html:not(.dark) .fi-sidebar, 
                    html:not(.dark) .fi-sidebar-nav, 
                    html:not(.dark) .fi-topbar, 
                    html:not(.dark) .fi-topbar > nav {
                        background-color: #F0F5FA !important;
                        border-color: #D2E4F5 !important;
                    }
                    
                    /* 3. العناوين والنصوص الأساسية بلون أزرق داكن فخم جداً ومقروء بوضوح */
                    html:not(.dark) h1, 
                    html:not(.dark) h2, 
                    html:not(.dark) h3, 
                    html:not(.dark) h4, 
                    html:not(.dark) .fi-header-heading, 
                    html:not(.dark) .fi-ta-header-heading, 
                    html:not(.dark) .fi-section-header-heading, 
                    html:not(.dark) .fi-ta-text-item, 
                    html:not(.dark) p, 
                    html:not(.dark) span, 
                    html:not(.dark) label, 
                    html:not(.dark) th, 
                    html:not(.dark) td {
                        color: #0F2D4A !important;
                    }
                    h1, h2, h3, .fi-header-heading {
                        font-weight: 700 !important;
                    }
                    
                    /* 4. تلوين خلفية الفورمات، الأقسام، البطاقات، والجداول بلون سماوي ناعم جداً مائل للبياض */
                    html:not(.dark) .fi-section, 
                    html:not(.dark) .fi-ta-ctn, 
                    html:not(.dark) .fi-gds, 
                    html:not(.dark) .fi-fo-component-ctn, 
                    html:not(.dark) .fi-card, 
                    html:not(.dark) .fi-wi-ctn, 
                    html:not(.dark) .fi-tabs, 
                    html:not(.dark) .fi-fo-wizard {
                        border-radius: 20px !important;
                        border: 1px solid #D2E4F5 !important;
                        box-shadow: 0 10px 25px -5px rgba(29, 99, 184, 0.05) !important;
                        background-color: #F5F9FD !important;
                        overflow: hidden;
                    }
                    html:not(.dark) .fi-modal-window {
                        border-radius: 20px !important;
                        border: 1px solid #D2E4F5 !important;
                        box-shadow: 0 10px 25px -5px rgba(29, 99, 184, 0.05) !important;
                        background-color: #F5F9FD !important;
                        overflow-y: auto !important;
                        max-height: 90vh !important;
                    }

                    /* 5. ضبط حلفيات خلايا وهيدر الجداول */
                    html:not(.dark) .fi-ta-header-ctn, 
                    html:not(.dark) .fi-ta-content, 
                    html:not(.dark) .fi-ta-header, 
                    html:not(.dark) .fi-ta-row, 
                    html:not(.dark) .fi-ta-empty-state {
                        background-color: #F5F9FD !important;
                        border-bottom-color: #D2E4F5 !important;
                    }
                    html:not(.dark) .fi-ta-row:hover {
                        background-color: #EBF3FC !important;
                    }
                    
                    /* 6. تحسين مدخلات الحقول وصناديق البحث لتبدو عصرية */
                    html:not(.dark) input, 
                    html:not(.dark) select, 
                    html:not(.dark) textarea, 
                    html:not(.dark) .fi-input-wrp {
                        border-radius: 12px !important;
                        border-color: #B4D3F2 !important;
                        background-color: #ffffff !important;
                        color: #0F2D4A !important;
                    }
                    input:focus, select:focus, textarea:focus, .fi-input-wrp:focus-within {
                        border-color: #1D63B8 !important;
                        box-shadow: 0 0 0 2px rgba(29, 99, 184, 0.15) !important;
                    }
                    
                    /* 7. تلوين الأزرار الأساسية (Primary Buttons) بالأزرق الصريح الملوكي */
                    .fi-btn, .fi-ac-btn-action, .fi-btn-color-primary, button[type="submit"], .fi-ta-action, .fi-form-actions button {
                        border-radius: 12px !important;
                        background-color: #1D63B8 !important;
                        color: #ffffff !important;
                        font-weight: 600 !important;
                        border: none !important;
                        transition: all 0.2s ease-in-out !important;
                    }
                    
                    .fi-btn:hover, .fi-ac-btn-action:hover, .fi-btn-color-primary:hover, button[type="submit"]:hover, .fi-ta-action:hover {
                        background-color: #2575D6 !important;
                        color: #ffffff !important;
                        box-shadow: 0 4px 14px rgba(29, 99, 184, 0.25) !important;
                    }
                    .fi-btn svg, .fi-ac-btn-action svg, .fi-btn-color-primary svg, .fi-ta-action svg {
                        color: #ffffff !important;
                    }

                    /* 8. إجبار خيارات القائمة الجانبية عند التحديد */
                    .fi-sidebar-item-active,
                    .fi-sidebar-item-active a,
                    .fi-sidebar-item-active button,
                    .fi-sidebar-item-active svg,
                    .fi-sidebar-item-active span {
                        background-color: #1D63B8 !important;
                        color: #ffffff !important;
                        border-radius: 12px !important;
                    }
                    
                    html:not(.dark) .fi-sidebar-item:not(.fi-sidebar-item-active):hover {
                        background-color: #E1EDF7 !important;
                    }
                </style>
            '),
        );

        FilamentView::registerRenderHook(
            'panels::user-menu.before',
            fn (): string => Blade::render('
                <div class="flex items-center gap-1 px-3 py-2">
                    <a href="{{ route(\'language.switch\', [\'locale\' => app()->getLocale() === \'ar\' ? \'en\' : \'ar\']) }}"
                       class="flex items-center gap-1.5 rounded-lg px-3 py-1.5 text-xs font-semibold transition hover:bg-[#D2E4F5] dark:hover:bg-gray-800 text-[#1D63B8] dark:text-sky-400">
                        <span>{{ app()->getLocale() === \'ar\' ? \'EN\' : \'AR\' }}</span>
                    </a>
                </div>
            '),
        );
    }

    public function panel(Panel $panel): Panel
    {
        return $panel
            ->default()
            ->id('admin')
            ->path('admin')
            ->spa()
            ->darkMode(true) // <--- تم إضافة هذا السطر هنا لتفعيل الميزة برمجياً وظهور الزر
            ->broadcasting(false)
            ->login()
            ->brandName(config('app.name'))
            ->maxContentWidth(Width::Full)
            ->sidebarCollapsibleOnDesktop()
            ->globalSearchDebounce('300ms')
            ->globalSearchKeyBindings(['command+k', 'ctrl+k'])
            ->globalSearchFieldKeyBindingSuffix()
            ->globalSearchResourceOptIn()
            ->font('Cairo')
            
            ->colors([
                'primary' => [
                    50 => '#f3f7fc',
                    100 => '#e6f0fa',
                    200 => '#c8e1f5',
                    300 => '#96caed',
                    400 => '#5daee0',
                    500 => '#1D63B8',
                    600 => '#154da1',
                    700 => '#123e85',
                    800 => '#11356e',
                    900 => '#132e5c',
                    950 => '#0b1b3a',
                ],
                'gray' => [
                    50 => '#F0F5FA',
                    100 => '#E6F0FA',
                    200 => '#D2E4F5',
                    300 => '#B4D3F2',
                    400 => '#86B5E3',
                    500 => '#5C95D1',
                    600 => '#4377B8',
                    700 => '#345E9C',
                    800 => '#1E3A6B',
                    900 => '#0F2D4A',
                    950 => '#071526',
                ],
                'info' => Color::Sky,
                'success' => Color::Emerald,
                'warning' => Color::Amber,
                'danger' => Color::Rose,
            ])
            ->plugins([
                FilamentShieldPlugin::make(),
            ])
            ->resources($this->getResources())
            ->discoverPages(in: app_path('Filament/Pages'), for: 'App\\Filament\\Pages')
            ->pages([
                Dashboard::class,
                AppointmentsCalendar::class,
                PatientPage::class,
            ])
            ->widgets([
                AccountWidget::class,
            ])
            ->middleware([
                EncryptCookies::class,
                AddQueuedCookiesToResponse::class,
                StartSession::class,
                AuthenticateSession::class,
                ShareErrorsFromSession::class,
                VerifyCsrfToken::class,
                SubstituteBindings::class,
                DisableBladeIconComponents::class,
                DispatchServingFilamentEvent::class,
                SetLocale::class,
            ])
            ->authMiddleware([
                Authenticate::class,
            ]);
    }

    private function getResources(): array
    {
        $resources = [
            PatientResource::class,
            PatientSessionResource::class,
            AppointmentResource::class,
            DoctorResource::class,
            ProcTypeResource::class,
            TransactionResource::class,
            SystemSettingResource::class,
            DrugResource::class,
            PrescriptionResource::class,
        ];

        if (app(FeatureFlags::class)->inventoryEnabled()) {
            $resources[] = MaterialResource::class;
        }

        return $resources;
    }
}