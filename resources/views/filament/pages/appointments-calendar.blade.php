<x-filament-panels::page>
    <div class="calendar-page-container space-y-6" 
         x-data="{ activeDay: '{{ $days[0]['date']->toDateString() ?? now()->toDateString() }}' }">
        {{-- Month Header --}}
        <div class="calendar-header">
            <h2 class="text-xl font-semibold text-slate-900 dark:text-slate-100">{{ $monthLabel }}</h2>
            <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">{{ __('dental.calendar_subtitle') }}</p>
        </div>

        {{-- Weekday Headers --}}
        <div class="calendar-grid-days text-center text-sm font-medium text-slate-500 dark:text-slate-400">
            @foreach (['mon', 'tue', 'wed', 'thu', 'fri', 'sat', 'sun'] as $weekday)
                <div class="calendar-weekday-header">{{ __('dental.'.$weekday) }}</div>
            @endforeach
        </div>

        {{-- Calendar Grid --}}
        <div class="calendar-grid-days">
            @foreach ($days as $day)
                @php
                    $dateStr = $day['date']->toDateString();
                    $todayClass = $day['is_today'] ? 'bg-blue-50 dark:bg-blue-950/20 ring-1 ring-blue-200 dark:ring-blue-800' : '';
                    $todayNumClass = $day['is_today'] ? 'text-blue-600 dark:text-blue-400 font-bold' : '';
                @endphp
                <section
                    class="calendar-day-cell transition cursor-pointer {{ $todayClass }}"
                    :class="{ 'selected': activeDay === '{{ $dateStr }}' }"
                    x-on:click="activeDay = '{{ $dateStr }}'"
                >
                    <span class="calendar-day-number {{ $day['is_current_month'] ? '' : 'other-month' }} {{ $todayNumClass }}">
                        {{ $day['date']->format('d') }}
                    </span>
                    @if (count($day['appointments']) > 0)
                        <div class="calendar-appointment-indicator">
                            <span class="calendar-appointment-dot"></span>
                            <span class="calendar-appointment-count">{{ count($day['appointments']) }}</span>
                        </div>
                    @endif
                </section>
            @endforeach
        </div>

        {{-- Appointments Detail Panel --}}
        <div class="appointments-detail-panel">
            <div class="appointments-detail-header flex justify-between items-center">
                <h3 class="text-lg font-semibold text-slate-900 dark:text-slate-100">
                    {{ __('dental.calendar_details_title') }}
                </h3>
            </div>
            <div class="divide-y divide-slate-200 dark:divide-slate-800">
                @foreach ($days as $day)
                    <div x-show="activeDay === '{{ $day['date']->toDateString() }}'" x-cloak>
                        @if(count($day['appointments']) > 0)
                            <div class="p-6">
                                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                                    @foreach ($day['appointments'] as $appointment)
                                        <a href="{{ $appointment['url'] }}" class="appointment-card group">
                                            <div class="flex items-center justify-between mb-3">
                                                <span class="appointment-time-badge">{{ $appointment['time'] }}</span>
                                                <span class="text-xs text-slate-500 dark:text-slate-400 group-hover:text-primary-600 dark:group-hover:text-primary-400 transition">{{ $appointment['doctor'] }}</span>
                                            </div>
                                            <div class="font-semibold text-slate-900 dark:text-slate-100">{{ $appointment['title'] }}</div>
                                            <div class="text-sm text-slate-600 dark:text-slate-300 mt-1 flex items-center gap-2">
                                                <svg class="h-4 w-4 text-slate-400 dark:text-slate-500" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                    <path d="M20 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path>
                                                    <circle cx="9" cy="7" r="4"></circle>
                                                </svg>
                                                {{ $appointment['patient'] }}
                                            </div>
                                        </a>
                                    @endforeach
                                </div>
                            </div>
                        @else
                            <div class="empty-day-message flex flex-col items-center justify-center">
                                <svg class="h-12 w-12 text-slate-300 dark:text-slate-600 mb-3" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect>
                                    <line x1="16" y1="2" x2="16" y2="6"></line>
                                    <line x1="8" y1="2" x2="8" y2="6"></line>
                                    <line x1="3" y1="10" x2="21" y2="10"></line>
                                </svg>
                                {{ __('dental.calendar_no_appointments_day') }}
                            </div>
                        @endif
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</x-filament-panels::page>