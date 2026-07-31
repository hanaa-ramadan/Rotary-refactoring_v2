@php
    use App\Enums\AppointmentStatus;
    use Carbon\Carbon;

    $patient = $this->record;
    $patient->loadMissing(['appointments.doctor', 'transactions']);

    $avatarUrl = 'https://ui-avatars.com/api/?name=' . urlencode($patient->full_name)
        . '&color=ffffff&background=1D63B8&size=200&bold=true&font-size=0.4';

    $genderLabel = match(strtolower($patient->gender ?? '')) {
        'male'   => 'ذكر',
        'female' => 'أنثى',
        default  => 'غير محدد',
    };
    $genderIcon  = ($patient->gender === 'female') ? '♀' : '♂';
    $genderColor = ($patient->gender === 'female') ? '#e879f9' : '#38bdf8';

    $age = $patient->birth_date ? $patient->birth_date->age . ' سنة' : null;

    $balanceCents = $patient->ledger_balance_minor ?? 0;
    $balanceAbs   = number_format(abs($balanceCents) / 100, 2);
    $isDebit      = $balanceCents > 0;

    $appointments = $patient->appointments->sortByDesc('starts_at')->values();
    $totalAppts   = $appointments->count();
    $upcoming     = $appointments->filter(fn($a) => $a->starts_at >= now()
        && !in_array($a->status->value, ['cancelled','completed']))->values();

    // Calendar
    $now          = Carbon::now();
    $firstOfMonth = $now->copy()->startOfMonth();
    $daysInMonth  = $firstOfMonth->daysInMonth;
    $startDow     = $firstOfMonth->dayOfWeek;
    $todayNum     = (int) $now->format('j');
    $curYearMonth = $now->format('Y-m');

    $apptDays = $appointments
        ->filter(fn($a) => $a->starts_at->format('Y-m') === $curYearMonth)
        ->pluck('starts_at')
        ->map(fn($dt) => (int) $dt->format('j'))
        ->unique()->toArray();

    $statusMeta = [
        'scheduled' => ['label'=>'مجدول',   'color'=>'#3b82f6', 'bg'=>'rgba(59,130,246,0.1)',  'emoji'=>'🕐'],
        'confirmed' => ['label'=>'مؤكد',    'color'=>'#10b981', 'bg'=>'rgba(16,185,129,0.1)',  'emoji'=>'✅'],
        'completed' => ['label'=>'مكتمل',   'color'=>'#8b5cf6', 'bg'=>'rgba(139,92,246,0.1)',  'emoji'=>'✔️'],
        'cancelled' => ['label'=>'ملغى',    'color'=>'#ef4444', 'bg'=>'rgba(239,68,68,0.1)',   'emoji'=>'❌'],
        'no_show'   => ['label'=>'لم يحضر','color'=>'#f97316', 'bg'=>'rgba(249,115,22,0.1)',  'emoji'=>'🚫'],
    ];
@endphp

<x-filament-panels::page>

<style>
@import url('https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700;800;900&display=swap');

.vp-root { font-family:'Cairo',sans-serif; direction:rtl; display:flex; flex-direction:column; gap:24px; }

/* ─── HERO ─────────────────────────────────────────── */
.vp-hero {
    position:relative; border-radius:22px; padding:32px 36px;
    background:linear-gradient(135deg,#0a1e35 0%,#0f2d4a 40%,#1D63B8 100%);
    overflow:hidden; display:flex; align-items:center; gap:28px;
    box-shadow:0 24px 60px rgba(29,99,184,.35);
}
.vp-hero::before{content:'';position:absolute;top:-80px;right:-80px;width:300px;height:300px;border-radius:50%;background:rgba(255,255,255,.04);}
.vp-hero::after{content:'';position:absolute;bottom:-80px;left:-20px;width:250px;height:250px;border-radius:50%;background:rgba(255,255,255,.03);}
.vp-hero-accent{position:absolute;top:0;left:0;right:0;height:3px;background:linear-gradient(to right,#38bdf8,#1D63B8,#8b5cf6);}

.vp-avatar{width:100px;height:100px;border-radius:22px;object-fit:cover;border:3px solid rgba(255,255,255,.25);box-shadow:0 12px 32px rgba(0,0,0,.35);flex-shrink:0;position:relative;z-index:2;}

.vp-hero-info{flex:1;z-index:2;}
.vp-hero-name{font-size:28px;font-weight:900;color:#fff;margin:0 0 8px;letter-spacing:-.5px;}
.vp-hero-pills{display:flex;flex-wrap:wrap;gap:7px;margin-bottom:20px;}
.vp-pill{display:inline-flex;align-items:center;gap:5px;background:rgba(255,255,255,.12);
    backdrop-filter:blur(6px);border:1px solid rgba(255,255,255,.18);
    color:#dbeafe;font-size:12px;font-weight:700;padding:4px 13px;border-radius:20px;}
.vp-stats{display:flex;gap:0;}
.vp-stat{display:flex;flex-direction:column;align-items:center;padding:0 24px;border-left:1px solid rgba(255,255,255,.12);}
.vp-stat:last-child{border-left:none;}
.vp-stat-val{font-size:26px;font-weight:900;color:#fff;line-height:1;}
.vp-stat-lbl{font-size:10px;font-weight:700;text-transform:uppercase;letter-spacing:.07em;color:rgba(255,255,255,.5);margin-top:3px;}

.vp-record-badge{position:absolute;top:18px;left:24px;z-index:3;background:rgba(255,255,255,.12);
    backdrop-filter:blur(8px);border:1px solid rgba(255,255,255,.2);color:#bfdbfe;
    font-size:11px;font-weight:700;padding:5px 14px;border-radius:20px;display:flex;align-items:center;gap:6px;}

/* ─── INFO GRID ────────────────────────────────────── */
.vp-grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(210px,1fr));gap:12px;}
.vp-card{background:#fff;border:1px solid #e2e8f0;border-radius:14px;padding:16px;
    display:flex;align-items:flex-start;gap:12px;transition:.2s;cursor:default;}
.dark .vp-card{background:#182235;border-color:#2d3f5a;}
.vp-card:hover{box-shadow:0 8px 24px rgba(29,99,184,.1);transform:translateY(-2px);}
.vp-icon{width:38px;height:38px;border-radius:10px;display:flex;align-items:center;justify-content:center;flex-shrink:0;}
.vp-lbl{font-size:10px;font-weight:700;text-transform:uppercase;letter-spacing:.07em;color:#94a3b8;margin:0 0 3px;}
.vp-val{font-size:14px;font-weight:700;color:#1e293b;margin:0;word-break:break-word;}
.dark .vp-val{color:#e2e8f0;}
.vp-val.empty{color:#cbd5e1;font-style:italic;font-weight:400;}
.ic-b{background:#eff6ff;color:#1D63B8;} .ic-r{background:#fff1f2;color:#e11d48;}
.ic-v{background:#f5f3ff;color:#7c3aed;} .ic-g{background:#ecfdf5;color:#059669;}
.ic-a{background:#fffbeb;color:#d97706;} .ic-s{background:#f0f9ff;color:#0284c7;}
.ic-i{background:#eef2ff;color:#4338ca;}
.dark .ic-b{background:rgba(29,99,184,.15);color:#60a5fa;}
.dark .ic-r{background:rgba(225,29,72,.12);color:#fb7185;}
.dark .ic-v{background:rgba(124,58,237,.12);color:#a78bfa;}
.dark .ic-g{background:rgba(5,150,105,.12);color:#34d399;}
.dark .ic-a{background:rgba(217,119,6,.12);color:#fbbf24;}
.dark .ic-s{background:rgba(2,132,199,.12);color:#38bdf8;}
.dark .ic-i{background:rgba(67,56,202,.12);color:#818cf8;}

/* ─── TWO COL LAYOUT ───────────────────────────────── */
.vp-two{display:grid;grid-template-columns:1fr 360px;gap:22px;align-items:start;}
@media(max-width:900px){.vp-two{grid-template-columns:1fr;}}

.vp-section-title{font-size:14px;font-weight:800;color:#0f2d4a;margin:0 0 14px;
    display:flex;align-items:center;gap:8px;}
.dark .vp-section-title{color:#bfdbfe;}
.vp-section-title::after{content:'';flex:1;height:1px;background:linear-gradient(to left,transparent,#e2e8f0);}
.dark .vp-section-title::after{background:linear-gradient(to left,transparent,#2d3f5a);}

/* ─── APPOINTMENT CARDS ─────────────────────────────── */
.vp-appt-list{display:flex;flex-direction:column;gap:10px;}
.vp-appt{background:#fff;border:1px solid #f1f5f9;border-radius:14px;padding:14px 16px;
    display:flex;align-items:center;gap:14px;position:relative;overflow:hidden;
    transition:.2s;box-shadow:0 2px 6px rgba(0,0,0,.04);}
.dark .vp-appt{background:#182235;border-color:#2d3f5a;}
.vp-appt:hover{box-shadow:0 6px 22px rgba(29,99,184,.12);transform:translateY(-2px);}
.vp-appt-bar{position:absolute;right:0;top:0;bottom:0;width:4px;border-radius:0 14px 14px 0;}
.vp-appt-ico{width:42px;height:42px;border-radius:11px;display:flex;align-items:center;justify-content:center;font-size:19px;flex-shrink:0;}
.vp-appt-title{font-size:14px;font-weight:800;color:#1e293b;margin:0 0 5px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;}
.dark .vp-appt-title{color:#e2e8f0;}
.vp-appt-meta{display:flex;align-items:center;gap:8px;flex-wrap:wrap;}
.vp-appt-time{font-size:11px;font-weight:600;color:#64748b;display:flex;align-items:center;gap:3px;}
.dark .vp-appt-time{color:#94a3b8;}
.vp-status-chip{font-size:10px;font-weight:800;padding:2px 9px;border-radius:20px;}
.vp-doctor{font-size:11px;color:#94a3b8;font-weight:600;margin-top:3px;}

/* ─── CALENDAR ──────────────────────────────────────── */
.vp-cal-card{background:#fff;border:1px solid #e2e8f0;border-radius:18px;padding:20px;box-shadow:0 4px 16px rgba(0,0,0,.05);}
.dark .vp-cal-card{background:#182235;border-color:#2d3f5a;}
.vp-cal-head{display:flex;align-items:center;justify-content:space-between;margin-bottom:14px;}
.vp-cal-month{font-size:15px;font-weight:900;color:#1D63B8;}
.dark .vp-cal-month{color:#60a5fa;}
.vp-cal-grid{display:grid;grid-template-columns:repeat(7,1fr);gap:4px;text-align:center;}
.vp-dow{font-size:9px;font-weight:800;color:#94a3b8;text-transform:uppercase;padding:4px 0;}
.vp-day{aspect-ratio:1;display:flex;align-items:center;justify-content:center;border-radius:8px;
    font-size:12px;font-weight:600;color:#475569;position:relative;cursor:default;}
.dark .vp-day{color:#94a3b8;}
.vp-day.hapt{background:rgba(29,99,184,.1);color:#1D63B8;font-weight:900;}
.dark .vp-day.hapt{background:rgba(59,130,246,.18);color:#60a5fa;}
.vp-day.hapt::after{content:'';position:absolute;bottom:3px;left:50%;transform:translateX(-50%);
    width:4px;height:4px;border-radius:50%;background:#1D63B8;}
.dark .vp-day.hapt::after{background:#60a5fa;}
.vp-day.today{background:#1D63B8!important;color:#fff!important;font-weight:900;
    box-shadow:0 4px 14px rgba(29,99,184,.4);}
.vp-day.today::after{background:#fff!important;}
.vp-cal-legend{display:flex;justify-content:center;gap:16px;margin-top:12px;padding-top:12px;border-top:1px solid #f1f5f9;}
.dark .vp-cal-legend{border-top-color:#2d3f5a;}
.vp-leg-item{display:flex;align-items:center;gap:5px;font-size:10px;font-weight:700;color:#64748b;}

/* ─── UPCOMING MINI ─────────────────────────────────── */
.vp-upcoming-item{display:flex;align-items:center;gap:10px;padding:10px;border-radius:10px;
    background:rgba(29,99,184,.05);border:1px solid rgba(29,99,184,.1);}
.vp-uday{text-align:center;min-width:36px;}
.vp-uday-num{font-size:20px;font-weight:900;color:#1D63B8;line-height:1;}
.dark .vp-uday-num{color:#60a5fa;}
.vp-uday-mon{font-size:9px;text-transform:uppercase;color:#94a3b8;font-weight:700;}

/* ─── BALANCE ───────────────────────────────────────── */
.vp-balance{border-radius:14px;padding:18px 20px;display:flex;align-items:center;gap:14px;border:1px solid;}
.vp-balance.ok{background:rgba(16,185,129,.07);border-color:rgba(16,185,129,.3);}
.vp-balance.debt{background:rgba(239,68,68,.06);border-color:rgba(239,68,68,.2);}

/* ─── EMPTY ─────────────────────────────────────────── */
.vp-empty{text-align:center;padding:36px;color:#94a3b8;}

@media(max-width:640px){
    .vp-hero{flex-direction:column;text-align:center;padding:24px 16px;}
    .vp-hero-pills{justify-content:center;}
    .vp-stats{justify-content:center;}
    .vp-record-badge{display:none;}
    .vp-grid{grid-template-columns:1fr 1fr;}
}
</style>

<div class="vp-root">

    {{-- ══════════════ HERO ══════════════ --}}
    <div class="vp-hero">
        <div class="vp-hero-accent"></div>

        @if($patient->record_number)
        <div class="vp-record-badge">
            <svg width="12" height="12" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
            ملف رقم: {{ $patient->record_number }}
        </div>
        @endif

        <img src="{{ $avatarUrl }}" alt="{{ $patient->full_name }}" class="vp-avatar">

        <div class="vp-hero-info">
            <h1 class="vp-hero-name">{{ $patient->full_name }}</h1>

            <div class="vp-hero-pills">
                <span class="vp-pill"><span style="color:{{ $genderColor }};font-size:15px;">{{ $genderIcon }}</span> {{ $genderLabel }}</span>
                @if($patient->blood_type)
                <span class="vp-pill">🩸 {{ $patient->blood_type }}</span>
                @endif
                @if($age)
                <span class="vp-pill">🎂 {{ $age }}</span>
                @endif
                @if($patient->insurance)
                <span class="vp-pill">🛡️ {{ $patient->insurance }}</span>
                @endif
            </div>

            <div class="vp-stats">
                <div class="vp-stat">
                    <span class="vp-stat-val">{{ $totalAppts }}</span>
                    <span class="vp-stat-lbl">مجموع المواعيد</span>
                </div>
                <div class="vp-stat">
                    <span class="vp-stat-val" style="color:#34d399;">{{ $upcoming->count() }}</span>
                    <span class="vp-stat-lbl">مواعيد قادمة</span>
                </div>
                <div class="vp-stat">
                    <span class="vp-stat-val" style="color:{{ $isDebit ? '#f87171' : '#34d399' }};">
                        {{ $isDebit ? '-' : '+' }}{{ $balanceAbs }}
                    </span>
                    <span class="vp-stat-lbl">الرصيد</span>
                </div>
            </div>
        </div>
    </div>

    {{-- ══════════════ INFO CARDS ══════════════ --}}
    <div class="vp-grid">

        <div class="vp-card">
            <div class="vp-icon ic-b"><svg width="18" height="18" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg></div>
            <div><p class="vp-lbl">الهاتف الرئيسي</p><p class="vp-val {{ !$patient->phone ? 'empty' : '' }}">{{ $patient->phone ?: '—' }}</p></div>
        </div>

        <div class="vp-card">
            <div class="vp-icon ic-s"><svg width="18" height="18" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 18h.01M8 21h8a2 2 0 002-2V5a2 2 0 00-2-2H8a2 2 0 00-2 2v14a2 2 0 002 2z"/></svg></div>
            <div><p class="vp-lbl">الهاتف الثانوي</p><p class="vp-val {{ !$patient->secondary_phone ? 'empty' : '' }}">{{ $patient->secondary_phone ?: '—' }}</p></div>
        </div>

        <div class="vp-card">
            <div class="vp-icon ic-v"><svg width="18" height="18" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg></div>
            <div><p class="vp-lbl">البريد الإلكتروني</p><p class="vp-val {{ !$patient->email ? 'empty' : '' }}">{{ $patient->email ?: '—' }}</p></div>
        </div>

        <div class="vp-card">
            <div class="vp-icon ic-r"><svg width="18" height="18" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 15.546c-.523 0-1.046.151-1.5.454a2.704 2.704 0 01-3 0 2.704 2.704 0 00-3 0 2.704 2.704 0 01-3 0 2.704 2.704 0 00-3 0 2.704 2.704 0 01-3 0 2.701 2.701 0 00-1.5-.454M9 6v2m3-2v2m3-2v2M9 3h.01M12 3h.01M15 3h.01M21 21v-7a2 2 0 00-2-2H5a2 2 0 00-2 2v7h18zm-3-9v-2a2 2 0 00-2-2H8a2 2 0 00-2 2v2h12z"/></svg></div>
            <div>
                <p class="vp-lbl">تاريخ الميلاد</p>
                <p class="vp-val {{ !$patient->birth_date ? 'empty' : '' }}">{{ $patient->birth_date ? $patient->birth_date->format('d / m / Y') : '—' }}</p>
            </div>
        </div>

        <div class="vp-card">
            <div class="vp-icon ic-g"><svg width="18" height="18" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg></div>
            <div><p class="vp-lbl">العنوان</p><p class="vp-val {{ !$patient->address ? 'empty' : '' }}">{{ $patient->address ?: '—' }}</p></div>
        </div>

        <div class="vp-card">
            <div class="vp-icon ic-a"><svg width="18" height="18" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg></div>
            <div><p class="vp-lbl">التأمين</p><p class="vp-val {{ !$patient->insurance ? 'empty' : '' }}">{{ $patient->insurance ?: '—' }}</p></div>
        </div>

        @if($patient->notes)
        <div class="vp-card" style="grid-column:span 2;">
            <div class="vp-icon ic-i"><svg width="18" height="18" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg></div>
            <div style="flex:1"><p class="vp-lbl">ملاحظات</p><p class="vp-val" style="font-size:13px;line-height:1.6;">{{ $patient->notes }}</p></div>
        </div>
        @endif
    </div>

    {{-- ══════════════ APPOINTMENTS + CALENDAR ══════════════ --}}
    <div class="vp-two">

        {{-- Left: Appointments List --}}
        <div>
            <p class="vp-section-title">
                <svg width="15" height="15" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                سجل المواعيد &nbsp;<span style="background:#eff6ff;color:#1D63B8;font-size:11px;padding:2px 9px;border-radius:20px;">{{ $totalAppts }}</span>
            </p>

            @if($appointments->isEmpty())
            <div class="vp-empty">
                <div style="font-size:40px;margin-bottom:10px;">📅</div>
                <div style="font-size:14px;font-weight:600;">لا توجد مواعيد مسجلة</div>
            </div>
            @else
            <div class="vp-appt-list">
                @foreach($appointments->take(20) as $appt)
                @php
                    $sv  = $appt->status->value;
                    $m   = $statusMeta[$sv] ?? ['label'=>$sv,'color'=>'#94a3b8','bg'=>'rgba(148,163,184,0.1)','emoji'=>'📅'];
                @endphp
                <div class="vp-appt">
                    <div class="vp-appt-bar" style="background:{{ $m['color'] }};"></div>
                    <div class="vp-appt-ico" style="background:{{ $m['bg'] }};">{{ $m['emoji'] }}</div>
                    <div style="flex:1;min-width:0;">
                        <p class="vp-appt-title">{{ $appt->title ?: 'موعد طبي' }}</p>
                        <div class="vp-appt-meta">
                            <span class="vp-appt-time">
                                <svg width="11" height="11" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                {{ $appt->starts_at->format('d/m/Y') }}
                            </span>
                            <span class="vp-appt-time">
                                <svg width="11" height="11" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                {{ $appt->starts_at->format('H:i') }}@if($appt->ends_at) — {{ $appt->ends_at->format('H:i') }}@endif
                            </span>
                            <span class="vp-status-chip" style="background:{{ $m['bg'] }};color:{{ $m['color'] }};border:1px solid {{ $m['color'] }}44;">{{ $m['label'] }}</span>
                        </div>
                        @if($appt->doctor)
                        <div class="vp-doctor">👨‍⚕️ د. {{ $appt->doctor->full_name }}</div>
                        @endif
                    </div>
                    <a href="{{ url('/admin/appointments/'.$appt->id.'/edit') }}"
                       style="background:#f8fafc;border:1px solid #e2e8f0;color:#475569;padding:8px 12px;border-radius:8px;font-size:11px;font-weight:700;text-decoration:none;white-space:nowrap;flex-shrink:0;">
                        ✏️ تعديل
                    </a>
                </div>
                @endforeach
            </div>
            @endif
        </div>

        {{-- Right: Calendar + Upcoming + Balance --}}
        <div style="display:flex;flex-direction:column;gap:16px;">

            {{-- Calendar --}}
            <div class="vp-cal-card">
                <div class="vp-cal-head">
                    <span class="vp-cal-month">📅 {{ $firstOfMonth->translatedFormat('F Y') }}</span>
                    @if(count($apptDays))
                    <span style="font-size:11px;font-weight:700;color:#60a5fa;background:rgba(59,130,246,.1);padding:3px 10px;border-radius:20px;">{{ count($apptDays) }} موعد</span>
                    @endif
                </div>

                <div class="vp-cal-grid">
                    @foreach(['ح','ن','ث','ر','خ','ج','س'] as $d)
                    <div class="vp-dow">{{ $d }}</div>
                    @endforeach

                    @for($i=0;$i<$startDow;$i++)<div></div>@endfor

                    @for($d=1;$d<=$daysInMonth;$d++)
                    <div class="vp-day {{ $d===$todayNum ? 'today' : (in_array($d,$apptDays) ? 'hapt' : '') }}">{{ $d }}</div>
                    @endfor
                </div>

                <div class="vp-cal-legend">
                    <div class="vp-leg-item"><span style="width:10px;height:10px;background:#1D63B8;border-radius:50%;display:inline-block;"></span> اليوم</div>
                    <div class="vp-leg-item"><span style="width:10px;height:10px;background:rgba(29,99,184,.25);border-radius:50%;display:inline-block;"></span> موعد</div>
                </div>
            </div>

            {{-- Upcoming --}}
            @if($upcoming->isNotEmpty())
            <div class="vp-cal-card">
                <p class="vp-section-title" style="font-size:13px;margin-bottom:12px;">⏳ المواعيد القادمة</p>
                <div style="display:flex;flex-direction:column;gap:8px;">
                    @foreach($upcoming->take(5) as $ua)
                    @php $sv2=$ua->status->value; $m2=$statusMeta[$sv2]??['label'=>$sv2,'color'=>'#94a3b8','bg'=>'rgba(148,163,184,.1)','emoji'=>'📅']; @endphp
                    <div class="vp-upcoming-item">
                        <div class="vp-uday">
                            <div class="vp-uday-num">{{ $ua->starts_at->format('d') }}</div>
                            <div class="vp-uday-mon">{{ $ua->starts_at->format('M') }}</div>
                        </div>
                        <div style="flex:1;min-width:0;">
                            <div style="font-size:12px;font-weight:800;color:#1e293b;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;" class="dark:text-slate-200">{{ $ua->title ?: 'موعد طبي' }}</div>
                            <div style="font-size:10px;color:#94a3b8;">{{ $ua->starts_at->format('H:i') }}</div>
                        </div>
                        <span style="font-size:9px;font-weight:800;padding:2px 7px;border-radius:20px;background:{{ $m2['bg'] }};color:{{ $m2['color'] }};">{{ $m2['label'] }}</span>
                    </div>
                    @endforeach
                </div>
            </div>
            @endif

            {{-- Balance --}}
            <div class="vp-balance {{ $isDebit ? 'debt' : 'ok' }}">
                <div style="font-size:30px;">{{ $isDebit ? '🔴' : '💚' }}</div>
                <div>
                    <p style="font-size:10px;font-weight:800;text-transform:uppercase;letter-spacing:.07em;color:{{ $isDebit ? '#dc2626' : '#059669' }};margin:0 0 3px;">رصيد الحساب</p>
                    <p style="font-size:24px;font-weight:900;color:{{ $isDebit ? '#dc2626' : '#059669' }};margin:0;">{{ $isDebit ? '-' : '+' }} {{ $balanceAbs }}</p>
                </div>
            </div>
        </div>
    </div>

    {{-- Relation Managers (sessions, transactions…) --}}
    @foreach ($this->getRelationManagers() as $manager)
        {{ $manager }}
    @endforeach

</div>

</x-filament-panels::page>
