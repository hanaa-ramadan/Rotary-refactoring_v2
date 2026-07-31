@php
    $stats = collect($getState())->reverse()->values();
    $labels = $stats->pluck('month')->map(fn($m) => \Carbon\Carbon::parse($m)->translatedFormat('F Y'))->toArray();
    $data = $stats->pluck('count')->toArray();
    
    $totalAppointments = $stats->sum('count');
    $averageAppointments = $stats->count() > 0 ? round($stats->average('count'), 1) : 0;
    $maxAppointment = $stats->max('count');
    $bestMonth = $stats->firstWhere('count', $maxAppointment)['month'] ?? null;
    $bestMonthName = $bestMonth ? \Carbon\Carbon::parse($bestMonth)->translatedFormat('F Y') : 'N/A';
@endphp

<style>
    .stats-container {
        display: flex;
        flex-direction: column;
        gap: 20px;
        width: 100%;
        margin-top: 10px;
    }
    .kpi-row {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 15px;
    }
    @media (max-width: 768px) {
        .kpi-row {
            grid-template-columns: 1fr;
        }
    }
    .kpi-card {
        background: #ffffff;
        border: 1px solid #D2E4F5;
        border-radius: 12px;
        padding: 15px;
        display: flex;
        align-items: center;
        gap: 12px;
    }
    .dark .kpi-card {
        background: #182235;
        border-color: #2D3748;
    }
    .kpi-icon-wrapper {
        padding: 10px;
        border-radius: 8px;
        display: flex;
        align-items: center;
        justify-content: center;
        width: 44px;
        height: 44px;
    }
    .kpi-icon-blue { background: #E6F0FA; color: #1D63B8; }
    .kpi-icon-emerald { background: #ECFDF5; color: #059669; }
    .kpi-icon-amber { background: #FEF3C7; color: #D97706; }
    .dark .kpi-icon-blue { background: rgba(29, 99, 184, 0.2); color: #60A5FA; }
    .dark .kpi-icon-emerald { background: rgba(16, 185, 129, 0.2); color: #34D399; }
    .dark .kpi-icon-amber { background: rgba(245, 158, 11, 0.2); color: #FBBF24; }
    
    .kpi-content {
        display: flex;
        flex-direction: column;
        align-items: flex-start;
        text-align: right;
        flex: 1;
    }
    .kpi-content p {
        margin: 0;
        font-size: 11px;
        color: #718096;
        width: 100%;
    }
    .kpi-content h4 {
        margin: 2px 0 0 0;
        font-size: 18px;
        font-weight: 700;
        color: #0F2D4A;
        width: 100%;
    }
    .dark .kpi-content h4 {
        color: #ffffff;
    }
    .chart-details-row {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 20px;
    }
    @media (max-width: 1024px) {
        .chart-details-row {
            grid-template-columns: 1fr;
        }
    }
    .card-panel {
        background: #ffffff;
        border: 1px solid #D2E4F5;
        border-radius: 16px;
        padding: 20px;
        display: flex;
        flex-direction: column;
    }
    .dark .card-panel {
        background: #182235;
        border-color: #2D3748;
    }
    .card-panel-title {
        font-size: 14px;
        font-weight: 700;
        color: #0F2D4A;
        margin-bottom: 5px;
        display: flex;
        align-items: center;
        gap: 8px;
        justify-content: flex-start;
    }
    .dark .card-panel-title {
        color: #ffffff;
    }
    .card-panel-subtitle {
        font-size: 11px;
        color: #A0AEC0;
        margin-bottom: 15px;
        text-align: right;
    }
    .chart-container {
        position: relative;
        width: 100%;
        height: 220px;
    }
    .progress-list {
        display: flex;
        flex-direction: column;
        gap: 12px;
        text-align: right;
    }
    .progress-item {
        display: flex;
        flex-direction: column;
        gap: 4px;
    }
    .progress-item-header {
        display: flex;
        justify-content: space-between;
        font-size: 11px;
        font-weight: 500;
        color: #4A5568;
    }
    .dark .progress-item-header {
        color: #CBD5E0;
    }
    .progress-item-bar-bg {
        width: 100%;
        background: #EDF2F7;
        border-radius: 9999px;
        height: 8px;
        overflow: hidden;
    }
    .dark .progress-item-bar-bg {
        background: #2D3748;
    }
    .progress-item-bar-fill {
        background: linear-gradient(90deg, #1D63B8, #2575D6);
        height: 100%;
        border-radius: 9999px;
        transition: width 0.5s ease;
    }
</style>

<div class="stats-container">
    <!-- كروت ملخص الإحصائيات (Key Performance Indicators) -->
    <div class="kpi-row">
        <!-- كرت إجمالي المرضى -->
        <div class="kpi-card">
            <div class="kpi-icon-wrapper kpi-icon-blue">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path>
                    <circle cx="9" cy="7" r="4"></circle>
                    <path d="M23 21v-2a4 4 0 0 0-3-3.87"></path>
                    <path d="M16 3.13a4 4 0 0 1 0 7.75"></path>
                </svg>
            </div>
            <div class="kpi-content">
                <p>إجمالي الحالات (6 أشهر)</p>
                <h4>{{ $totalAppointments }}</h4>
            </div>
        </div>

        <!-- كرت المتوسط الشهري -->
        <div class="kpi-card">
            <div class="kpi-icon-wrapper kpi-icon-emerald">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <line x1="18" y1="20" x2="18" y2="10"></line>
                    <line x1="12" y1="20" x2="12" y2="4"></line>
                    <line x1="6" y1="20" x2="6" y2="14"></line>
                </svg>
            </div>
            <div class="kpi-content">
                <p>المتوسط الشهري</p>
                <h4>{{ $averageAppointments }} <span style="font-size: 11px; font-weight: normal; color: #A0AEC0;">حالة/شهر</span></h4>
            </div>
        </div>

        <!-- كرت أفضل شهر أداءً -->
        <div class="kpi-card">
            <div class="kpi-icon-wrapper kpi-icon-amber">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"></polygon>
                </svg>
            </div>
            <div class="kpi-content">
                <p>أعلى أداء شهري</p>
                <h4>{{ $maxAppointment }} <span style="font-size: 10px; font-weight: normal; color: #A0AEC0;">في {{ $bestMonthName }}</span></h4>
            </div>
        </div>
    </div>

    <!-- الرسم البياني التفاعلي وجدول البيانات -->
    <div class="chart-details-row">
        <!-- كرت الرسم البياني -->
        <div class="card-panel">
            <div class="card-panel-title">
                <span style="width: 10px; height: 10px; border-radius: 50%; background-color: #1D63B8; display: inline-block;"></span>
                مسار معالجة الحالات
            </div>
            <div class="card-panel-subtitle">تطور عدد الحالات المعالجة خلال الأشهر الستة الماضية</div>
            <div class="chart-container">
                <canvas id="doctorMonthlyChart"></canvas>
            </div>
        </div>

        <!-- كرت تفاصيل البيانات والتقدم الشهري -->
        <div class="card-panel">
            <div class="card-panel-title">التفاصيل الشهرية ومستوى الإنجاز</div>
            <div class="card-panel-subtitle">مقارنة الأداء الشهري للطبيب</div>
            <div class="progress-list">
                @foreach($stats as $index => $stat)
                    @php
                        $percentage = $maxAppointment > 0 ? ($stat['count'] / $maxAppointment) * 100 : 0;
                        $monthFormatted = \Carbon\Carbon::parse($stat['month'])->translatedFormat('F Y');
                    @endphp
                    <div class="progress-item">
                        <div class="progress-item-header">
                            <span style="font-weight: bold; color: #1D63B8;">{{ $stat['count'] }} حالة</span>
                            <span>{{ $monthFormatted }}</span>
                        </div>
                        <div class="progress-item-bar-bg">
                            <div class="progress-item-bar-fill" style="width: {{ $percentage }}%"></div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const ctx = document.getElementById('doctorMonthlyChart').getContext('2d');
        
        const primaryGradient = ctx.createLinearGradient(0, 0, 0, 200);
        primaryGradient.addColorStop(0, 'rgba(29, 99, 184, 0.3)');
        primaryGradient.addColorStop(1, 'rgba(29, 99, 184, 0.0)');

        new Chart(ctx, {
            type: 'line',
            data: {
                labels: {!! json_encode($labels) !!},
                datasets: [{
                    label: 'الحالات المعالجة',
                    data: {!! json_encode($data) !!},
                    borderColor: '#1D63B8',
                    borderWidth: 3,
                    backgroundColor: primaryGradient,
                    fill: true,
                    tension: 0.4,
                    pointBackgroundColor: '#1D63B8',
                    pointBorderColor: '#ffffff',
                    pointBorderWidth: 2,
                    pointRadius: 5,
                    pointHoverRadius: 7
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: false
                    },
                    tooltip: {
                        backgroundColor: '#0F2D4A',
                        titleColor: '#ffffff',
                        bodyColor: '#ffffff',
                        cornerRadius: 8,
                        padding: 10,
                        displayColors: false
                    }
                },
                scales: {
                    x: {
                        grid: {
                            display: false
                        },
                        ticks: {
                            color: '#86B5E3',
                            font: {
                                size: 10,
                                family: 'Cairo'
                            }
                        }
                    },
                    y: {
                        grid: {
                            color: 'rgba(180, 211, 242, 0.2)'
                        },
                        border: {
                            dash: [5, 5]
                        },
                        ticks: {
                            color: '#86B5E3',
                            font: {
                                size: 10
                            },
                            stepSize: 1
                        },
                        min: 0
                    }
                }
            }
        });
    });
</script>