<?php

declare(strict_types=1);

namespace App\Filament\Pages;

use App\Filament\Resources\Appointments\AppointmentResource;
use App\Models\Appointment;
use BackedEnum;
use Carbon\CarbonImmutable;
use Filament\Actions\Action;
use Filament\Pages\Page;
use UnitEnum;

class AppointmentsCalendar extends Page
{
    protected string $view = 'filament.pages.appointments-calendar';

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-calendar';

    protected static string|UnitEnum|null $navigationGroup = 'Scheduling';

    public static function getNavigationLabel(): string
    {
        return __('dental.calendar_month_label');
    }

    public function getTitle(): string
    {
        return __('dental.calendar_month_label');
    }

    public function getHeading(): string
    {
        return '';
    }

    public string $month;

    public function mount(): void
    {
        $this->month = request()->string('month')->toString() ?: now()->format('Y-m');
    }

    protected function getHeaderActions(): array
    {
        return [
            Action::make('previous')
                ->label(__('dental.calendar_btn_prev'))
                ->icon('heroicon-o-chevron-left')
                ->url(static::getUrl(['month' => $this->periodStart()->subMonth()->format('Y-m')])),
            Action::make('today')
                ->label(__('dental.calendar_btn_today'))
                ->url(static::getUrl(['month' => now()->format('Y-m')])),
            Action::make('next')
                ->label(__('dental.calendar_btn_next'))
                ->icon('heroicon-o-chevron-right')
                ->iconPosition('after')
                ->url(static::getUrl(['month' => $this->periodStart()->addMonth()->format('Y-m')])),
            Action::make('new')
                ->label(__('dental.calendar_btn_new'))
                ->icon('heroicon-o-plus')
                ->url(AppointmentResource::getUrl('create')),
            Action::make('list')
                ->label(__('dental.calendar_btn_list'))
                ->icon('heroicon-o-bars-3')
                ->url(AppointmentResource::getUrl()),
        ];
    }

    protected function getViewData(): array
    {
        $periodStart = $this->periodStart();
        $gridStart = $periodStart->startOfWeek();
        $gridEnd = $periodStart->endOfMonth()->endOfWeek();

        $appointments = Appointment::query()
            ->with(['patient', 'doctor'])
            ->where('starts_at', '>=', $gridStart)
            ->where('starts_at', '<=', $gridEnd->endOfDay())
            ->orderBy('starts_at')
            ->get()
            ->groupBy(fn (Appointment $appointment): string => $appointment->starts_at->toDateString());

        $days = [];
        $cursor = $gridStart;

        while ($cursor->lessThanOrEqualTo($gridEnd)) {
            $dayAppointments = $appointments->get($cursor->toDateString(), collect())
                ->map(fn (Appointment $appointment): array => [
                    'title' => $appointment->title,
                    'time' => $appointment->starts_at->format('H:i'),
                    'patient' => $appointment->patient?->full_name ?? __('dental.calendar_unknown_patient'),
                    'doctor' => $appointment->doctor?->full_name ?? __('dental.calendar_unknown_doctor'),
                    'url' => AppointmentResource::getUrl('edit', ['record' => $appointment]),
                ])
                ->all();

            $days[] = [
                'date' => $cursor,
                'is_current_month' => $cursor->month === $periodStart->month,
                'is_today' => $cursor->isSameDay(now()),
                'appointments' => $dayAppointments,
            ];

            $cursor = $cursor->addDay();
        }

        return [
            'days' => $days,
            'monthLabel' => $periodStart->format('F Y'),
        ];
    }

    private function periodStart(): CarbonImmutable
    {
        return CarbonImmutable::parse($this->month.'-01');
    }
}
