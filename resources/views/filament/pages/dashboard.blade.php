<div class="mdc-wrap" dir="rtl">
<style>
@import url('https://fonts.googleapis.com/css2?family=Cairo:wght@300;400;500;600;700;800&family=Outfit:wght@300;400;500;600;700;800&display=swap');

/* ══ TOKENS ══ */
.mdc-wrap {
    --bg:       linear-gradient(135deg, #dbeafe 0%, #eff6ff 50%, #e0f2fe 100%);
    --surface:  rgba(255, 255, 255, 0.45);
    --surface-solid: #ffffff;
    --border:   rgba(255, 255, 255, 0.6);
    --border-h: rgba(255, 255, 255, 0.9);
    --txt:      #1e293b;
    --muted:    #64748b;
    --teal:     #0ea5e9;          /* Sky Blue */
    --teal-lt:  rgba(14, 165, 233, 0.1);
    --teal-h:   #0284c7;
    --sky:      #38bdf8;
    --sky-lt:   rgba(56, 189, 248, 0.1);
    --rose:     #f43f5e;
    --rose-lt:  rgba(244, 63, 94, 0.1);
    --green:    #10b981;
    --green-lt: rgba(16, 185, 129, 0.1);
    --amber:    #fbbf24;
    --amber-lt: rgba(251, 191, 36, 0.1);
    --dark-btn: #121826;
    --dark-btn-hover: #1e293b;
    --dark-btn-txt: #ffffff;
    --sh:       0 8px 32px 0 rgba(147, 197, 253, 0.15);
    --sh-md:    0 12px 40px 0 rgba(147, 197, 253, 0.25);
    --r:        24px;
    font-family: 'Cairo', 'Outfit', sans-serif;
    background: var(--bg);
    min-height: 100vh;
    color: var(--txt);
    padding: 30px;
    box-sizing: border-box;
    position: relative;
    overflow: hidden;
    width: 100%;
    max-width: 100%;
    margin: 0 auto;
}

.dark .mdc-wrap {
    --bg:       linear-gradient(135deg, #090f1d 0%, #060b18 50%, #0c1527 100%);
    --surface:  rgba(15, 23, 42, 0.45);
    --surface-solid: #0f172a;
    --border:   rgba(255, 255, 255, 0.08);
    --border-h: rgba(255, 255, 255, 0.15);
    --txt:      #f8fafc;
    --muted:    #94a3b8;
    --teal:     #38bdf8;          /* Sky Blue 400 */
    --teal-lt:  rgba(56, 189, 248, 0.1);
    --teal-h:   #0ea5e9;          /* Sky Blue 500 */
    --sky:      #38bdf8;
    --sky-lt:   rgba(56, 189, 248, 0.1);
    --rose:     #fb7185;
    --rose-lt:  rgba(251, 113, 133, 0.1);
    --green:    #34d399;
    --green-lt: rgba(52, 211, 153, 0.1);
    --amber:    #fbbf24;
    --amber-lt: rgba(251, 191, 36, 0.1);
    --dark-btn: #f8fafc;
    --dark-btn-hover: #e2e8f0;
    --dark-btn-txt: #0f172a;
    --sh:       0 8px 32px 0 rgba(0, 0, 0, 0.3);
    --sh-md:    0 12px 40px 0 rgba(0, 0, 0, 0.4);
}

/* Background Blobs */
.bg-blob {
    position: absolute;
    border-radius: 50%;
    filter: blur(100px);
    pointer-events: none;
    z-index: 0;
}
.blob-1 {
    top: -10%;
    left: -10%;
    width: 500px;
    height: 500px;
    background: radial-gradient(circle, rgba(14, 165, 233, 0.4) 0%, rgba(56, 189, 248, 0.1) 70%);
}
.blob-2 {
    bottom: 10%;
    right: -10%;
    width: 600px;
    height: 600px;
    background: radial-gradient(circle, rgba(139, 92, 246, 0.3) 0%, rgba(56, 189, 248, 0.1) 70%);
}
.blob-3 {
    top: 40%;
    left: 20%;
    width: 400px;
    height: 400px;
    background: radial-gradient(circle, rgba(244, 63, 94, 0.2) 0%, rgba(139, 92, 246, 0.05) 70%);
}
.dark .blob-1 {
    background: radial-gradient(circle, rgba(56, 189, 248, 0.15) 0%, rgba(0, 0, 0, 0) 70%);
}
.dark .blob-2 {
    background: radial-gradient(circle, rgba(139, 92, 246, 0.1) 0%, rgba(0, 0, 0, 0) 70%);
}
.dark .blob-3 {
    background: radial-gradient(circle, rgba(244, 63, 94, 0.08) 0%, rgba(0, 0, 0, 0) 70%);
}

/* ══ CARD ══ */
.card {
    background: var(--surface);
    backdrop-filter: blur(20px);
    -webkit-backdrop-filter: blur(20px);
    border: 1px solid var(--border);
    border-radius: var(--r);
    padding: 24px;
    box-shadow: var(--sh);
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    position: relative;
    z-index: 1;
}
.card:hover {
    background: rgba(255, 255, 255, 0.55);
    border-color: var(--border-h);
    box-shadow: var(--sh-md);
    transform: translateY(-2px);
}
.dark .card:hover {
    background: rgba(15, 23, 42, 0.55);
    border-color: var(--border-h);
}

.card-hd {
    display: flex; justify-content: space-between; align-items: center;
    margin-bottom: 20px; padding-bottom: 12px;
    border-bottom: 1px solid var(--border);
}
.card-hd h2 { font-size: 15px; font-weight: 700; color: var(--txt); margin: 0; }
.card-hd .hint { font-size: 11px; color: var(--muted); }

/* ══ HEADER ══ */
.pg-hd {
    display: flex; justify-content: space-between; align-items: center;
    margin-bottom: 24px; flex-wrap: wrap; gap: 16px;
    position: relative;
    z-index: 1;
}
.pg-hd h1 { font-size: 24px; font-weight: 800; color: var(--txt); }
.pg-hd p  { font-size: 14px; color: var(--muted); margin-top: 4px; }

/* ══ BUTTONS ══ */
.btn {
    display: inline-flex; align-items: center; gap: 8px;
    padding: 10px 22px; border-radius: 50px; font-size: 13px; font-weight: 700;
    cursor: pointer; border: 1px solid var(--border);
    background: rgba(255, 255, 255, 0.6); color: var(--txt);
    transition: all 0.2s ease; font-family: 'Cairo',sans-serif; white-space: nowrap;
    box-shadow: 0 2px 5px rgba(0,0,0,0.02);
}
.dark .btn {
    background: rgba(15, 23, 42, 0.6);
}
.btn:hover {
    background: var(--surface-solid);
    border-color: var(--border-h);
    transform: translateY(-1px);
    box-shadow: 0 4px 10px rgba(0,0,0,0.05);
}
.btn.teal {
    background: var(--teal);
    color: #fff;
    border-color: var(--teal);
    box-shadow: 0 4px 12px rgba(14, 165, 233, 0.25);
}
.btn.teal:hover {
    background: var(--teal-h);
    box-shadow: 0 6px 16px rgba(14, 165, 233, 0.35);
}
.btn.dark-accent {
    background: var(--dark-btn);
    color: var(--dark-btn-txt);
    border-color: var(--dark-btn);
    box-shadow: 0 4px 12px rgba(18, 24, 38, 0.15);
}
.btn.dark-accent:hover {
    background: var(--dark-btn-hover);
    box-shadow: 0 6px 16px rgba(18, 24, 38, 0.25);
}
.btn.soft {
    background: var(--teal-lt);
    color: var(--teal);
    border-color: transparent;
}
.btn.soft:hover {
    background: var(--teal);
    color: #fff;
}
.btn.sm {
    padding: 6px 16px;
    font-size: 11px;
}
.dark .btn.teal { color: #060b18; }
.dark .btn.soft:hover { color: #060b18; }
.btn-row   { display: flex; gap: 10px; flex-wrap: wrap; }

/* ══ BADGE ══ */
.badge {
    display: inline-flex; padding: 4px 12px; border-radius: 20px;
    font-size: 11px; font-weight: 700;
}
.badge.rose  { background: var(--rose-lt); color: var(--rose); }
.badge.green { background: var(--green-lt); color: var(--green); }
.badge.teal  { background: var(--teal-lt); color: var(--teal); }
.badge.sky   { background: var(--sky-lt); color: var(--sky); }

/* ══ GRIDS ══ */
.g2 { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; margin-bottom: 16px; }
.g2-main { display: grid; grid-template-columns: 1.6fr 1fr; gap: 24px; position: relative; z-index: 1; align-items: start; }
.gcol-wide { display: flex; flex-direction: column; gap: 24px; }
.gcol-narrow { display: flex; flex-direction: column; gap: 24px; }

/* ══ PATIENT FIELDS ══ */
.pt-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 16px 24px; }
.pt-f label { display: block; font-size: 10px; font-weight: 700; color: var(--muted); text-transform: uppercase; letter-spacing: .5px; margin-bottom: 4px; }
.pt-f span  { font-size: 14px; font-weight: 700; color: var(--txt); display: block; }
.pt-f .mono { font-family: 'Outfit', monospace; }

/* ══ STATS ══ */
.stat-box {
    background: rgba(255, 255, 255, 0.35);
    border: 1px solid var(--border);
    border-radius: 14px; padding: 14px;
    box-shadow: inset 0 2px 4px rgba(255, 255, 255, 0.1);
    transition: transform 0.2s ease, background 0.2s ease;
}
.dark .stat-box {
    background: rgba(30, 41, 59, 0.3);
    box-shadow: none;
}
.stat-box:hover {
    transform: scale(1.02);
    background: rgba(255, 255, 255, 0.5);
}
.dark .stat-box:hover {
    background: rgba(30, 41, 59, 0.4);
}
.stat-box .lbl { font-size: 11px; font-weight: 700; color: var(--muted); text-transform: uppercase; letter-spacing: .4px; }
.stat-box .val { font-size: 20px; font-weight: 800; font-family: 'Outfit',sans-serif; margin-top: 4px; }

/* ══ PROGRESS ══ */
.prog {
    background: rgba(255, 255, 255, 0.25);
    border: 1px solid var(--border);
    border-radius: 14px; padding: 16px;
}
.dark .prog {
    background: rgba(30, 41, 59, 0.2);
}
.prog-hd { display: flex; justify-content: space-between; font-size: 13px; font-weight: 700; margin-bottom: 10px; }
.prog-pct { color: var(--teal); font-family: 'Outfit', monospace; font-weight: 800; }
.prog-track { height: 8px; background: rgba(0, 0, 0, 0.05); border-radius: 8px; overflow: hidden; }
.dark .prog-track { background: rgba(255, 255, 255, 0.08); }
.prog-fill { height: 100%; background: linear-gradient(90deg, var(--teal), #38bdf8); border-radius: 8px; }
.prog-ft { display: flex; justify-content: space-between; font-size: 11px; color: var(--muted); font-weight: 600; margin-top: 8px; }

/* ══ CHART ══ */
.chart-body { display: flex; align-items: flex-end; gap: 6px; height: 130px; padding-top: 12px; }
.chart-col  { display: flex; flex-direction: column; align-items: center; gap: 8px; flex: 1; transition: transform 0.2s ease; }
.chart-col:hover { transform: translateY(-2px); }
.bar-grp    { display: flex; gap: 4px; align-items: flex-end; height: 100px; width: 100%; justify-content: center; }
.bar        { width: 10px; border-radius: 5px 5px 0 0; transition: height 0.3s ease; }
.bar.c      { background: linear-gradient(180deg, var(--teal), #0284c7); }
.bar.p      { background: linear-gradient(180deg, var(--sky), #0ea5e9); }
.chart-lbl  { font-size: 10px; font-weight: 700; color: var(--muted); font-family: 'Outfit',monospace; }
.chart-leg  { display: flex; gap: 16px; justify-content: flex-end; margin-bottom: 12px; }
.leg-i      { display: flex; align-items: center; gap: 6px; font-size: 11px; font-weight: 700; color: var(--muted); }
.leg-dot    { width: 8px; height: 8px; border-radius: 50%; }

/* ══ APPOINTMENTS ══ */
.appt-list { display: flex; flex-direction: column; gap: 6px; }
.appt-item {
    display: flex; align-items: center; gap: 14px;
    padding: 12px; border-radius: 14px; cursor: pointer;
    transition: all 0.2s ease;
}
.appt-item:hover {
    background: rgba(255, 255, 255, 0.5);
    transform: translateX(-4px);
}
.dark .appt-item:hover {
    background: rgba(255, 255, 255, 0.05);
}
.appt-photo {
    width: 48px; height: 48px; border-radius: 16px; flex-shrink: 0;
    object-fit: cover; object-position: top center;
    border: 2px solid rgba(255, 255, 255, 0.8);
    box-shadow: 0 4px 10px rgba(0,0,0,0.05);
}
.dark .appt-photo {
    border-color: rgba(255,255,255,0.1);
}
.appt-init {
    width: 48px; height: 48px; border-radius: 16px; flex-shrink: 0;
    display: flex; align-items: center; justify-content: center;
    font-size: 18px; font-weight: 800; color: #fff;
    box-shadow: 0 4px 10px rgba(0,0,0,0.05);
}
.appt-info { flex: 1; min-width: 0; }
.appt-name { font-size: 14px; font-weight: 700; color: var(--txt); overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
.appt-spec { font-size: 12px; color: var(--muted); margin-top: 2px; }
.appt-pat  { font-size: 11px; color: var(--muted); margin-top: 3px; }
.appt-time { flex-shrink: 0; text-align: left; }
.appt-time .t1 { font-size: 13px; font-weight: 700; color: var(--txt); font-family: 'Outfit',monospace; }
.appt-time .t2 { font-size: 11px; color: var(--muted); font-family: 'Outfit',monospace; }
.appt-sep  { height: 1px; background: var(--border); margin: 4px 0; }

.new-appt {
    width: 100%; margin-top: 16px; padding: 12px;
    border-radius: 50px; border: none;
    background: var(--dark-btn); color: var(--dark-btn-txt);
    font-size: 13px; font-weight: 700; cursor: pointer;
    transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1);
    display: flex; align-items: center; justify-content: center; gap: 8px;
    box-shadow: 0 4px 12px rgba(18, 24, 38, 0.15);
}
.new-appt:hover {
    background: var(--dark-btn-hover);
    transform: translateY(-1px);
    box-shadow: 0 6px 16px rgba(18, 24, 38, 0.25);
}

/* ══ CALENDAR ══ */
.cal-nav { display: flex; align-items: center; justify-content: space-between; margin-bottom: 16px; }
.cal-mn  { font-size: 16px; font-weight: 800; color: var(--txt); }
.cal-yr  { font-size: 12px; color: var(--muted); margin-top: 2px; }
.cal-arr {
    width: 32px; height: 32px; border-radius: 50%;
    border: 1px solid var(--border); background: rgba(255, 255, 255, 0.5);
    display: flex; align-items: center; justify-content: center;
    cursor: pointer; font-size: 14px; color: var(--txt); transition: all 0.2s ease;
}
.dark .cal-arr {
    background: rgba(15, 23, 42, 0.5);
}
.cal-arr:hover {
    background: var(--teal);
    color: #fff;
    border-color: var(--teal);
    transform: scale(1.05);
}
.cal-arr-wrap { display: flex; gap: 8px; }

.cal-hdr { display: grid; grid-template-columns: repeat(7,1fr); text-align: center; margin-bottom: 8px; }
.cal-hdr span { font-size: 10px; font-weight: 700; color: var(--muted); padding: 4px 0; text-transform: uppercase; }

.cal-grid { display: grid; grid-template-columns: repeat(7,1fr); gap: 4px; }
.cal-day {
    aspect-ratio: 1; display: flex; align-items: center; justify-content: center;
    font-size: 13px; font-weight: 600; border-radius: 12px; cursor: pointer;
    color: var(--txt); transition: all 0.2s ease; position: relative;
    font-family: 'Outfit',monospace;
}
.cal-day:hover:not(.empty) {
    background: var(--teal-lt);
    color: var(--teal);
    transform: scale(1.05);
}
.cal-day.today {
    background: var(--dark-btn);
    color: var(--dark-btn-txt);
    font-weight: 800;
    box-shadow: 0 4px 10px rgba(0, 0, 0, 0.15);
}
.cal-day.selected:not(.today) {
    background: var(--teal-lt);
    color: var(--teal);
    font-weight: 800;
    border: 1px solid var(--teal);
}
.cal-day.has-appt::after {
    content: ''; position: absolute; bottom: 5px; left: 50%; transform: translateX(-50%);
    width: 5px; height: 5px; border-radius: 50%; background: var(--teal);
}
.cal-day.today.has-appt::after { background: var(--teal); }
.cal-day.empty { cursor: default; }

.cal-legend { display: flex; gap: 14px; margin-top: 14px; padding-top: 12px; border-top: 1px solid var(--border); flex-wrap: wrap; }
.cal-legend .li { display: flex; align-items: center; gap: 6px; font-size: 11px; color: var(--muted); font-weight: 600; }
.cal-legend .dot { width: 8px; height: 8px; border-radius: 50%; }

/* ══ DOCTOR NOTES ══ */
.notes-list { display: flex; flex-direction: column; gap: 12px; }
.note-item { display: flex; gap: 14px; align-items: flex-start; padding: 12px; border-radius: 12px; transition: all 0.2s ease; }
.note-item:hover {
    background: rgba(255, 255, 255, 0.5);
    transform: translateX(-2px);
}
.dark .note-item:hover {
    background: rgba(255, 255, 255, 0.05);
}
.note-av {
    width: 36px; height: 36px; border-radius: 12px; flex-shrink: 0;
    display: flex; align-items: center; justify-content: center;
    font-size: 14px; font-weight: 800; color: #fff;
    box-shadow: 0 2px 6px rgba(0,0,0,0.05);
}
.note-doc  { font-size: 13px; font-weight: 700; color: var(--txt); }
.note-spec { font-size: 11px; color: var(--muted); margin-top: 2px; }
.note-txt  { font-size: 12px; color: var(--muted); line-height: 1.6; margin-top: 6px; }

/* ══ TABLE ══ */
.tbl-wrap { overflow-x: auto; border-radius: 14px; border: 1px solid var(--border); background: rgba(255, 255, 255, 0.15); }
.dark .tbl-wrap { background: rgba(30, 41, 59, 0.1); }
.mdc-tbl  { width: 100%; border-collapse: collapse; text-align: right; font-size: 13px; }
.mdc-tbl th { background: rgba(0, 0, 0, 0.02); padding: 14px 18px; font-weight: 700; color: var(--muted); border-bottom: 1px solid var(--border); white-space: nowrap; }
.dark .mdc-tbl th { background: rgba(255, 255, 255, 0.02); }
.mdc-tbl td { padding: 14px 18px; border-bottom: 1px solid var(--border); font-weight: 500; }
.mdc-tbl tr:last-child td { border-bottom: none; }
.mdc-tbl tr:hover td { background: rgba(255, 255, 255, 0.4); }
.dark .mdc-tbl tr:hover td { background: rgba(255, 255, 255, 0.04); }
.mv { font-family: 'Outfit',monospace; font-weight: 700; }
.rv { color: var(--rose); }
.gv { color: var(--green); }

/* ══ RESPONSIVE OVERRIDES (MOBILE & TABLET) ══ */
@media (max-width: 1024px) {
    .g2-main { grid-template-columns: 1fr; gap: 20px; }
    .mdc-wrap { padding: 20px; }
}

@media (max-width: 768px) {
    .g2 { grid-template-columns: 1fr !important; gap: 12px; }
}

@media (max-width: 640px) {
    /* Full-Bleed on mobile to eliminate parent padding margins */
    .mdc-wrap {
        margin: -16px -16px -24px -16px !important;
        width: calc(100% + 32px) !important;
        max-width: calc(100% + 32px) !important;
        border-radius: 0 !important;
        padding: 16px 12px !important;
    }
    
    .card {
        padding: 16px 12px !important;
        border-radius: 16px !important;
    }
    
    .pg-hd {
        margin-bottom: 16px !important;
        gap: 8px !important;
    }
    .pg-hd h1 {
        font-size: 20px !important;
    }
    .pg-hd p {
        font-size: 12px !important;
    }
    
    .btn {
        padding: 8px 16px !important;
        font-size: 12px !important;
    }
    
    .pt-grid {
        grid-template-columns: 1fr !important;
        gap: 12px !important;
    }
    
    .pt-f[style*="grid-column:span 2;"], 
    .pt-f[style*="grid-column: span 2;"] {
        grid-column: span 1 !important;
    }
    
    .mdc-tbl th, .mdc-tbl td {
        padding: 10px 12px !important;
        font-size: 11.5px !important;
    }
}

@media (max-width: 480px) {
    .bar {
        width: 6px !important;
    }
    .bar-grp {
        gap: 2px !important;
    }
    .chart-body {
        gap: 3px !important;
    }
}
</style>

<x-filament-panels::page>
<div class="mdc-wrap" x-data="{
    selDay: {{ $calToday }},
    appts: {{ json_encode($apptDatesThisMonth) }},
    today: {{ $calToday }}
}">
    {{-- Decorative Background Blobs for Glassmorphism --}}
    <div class="bg-blob blob-1"></div>
    <div class="bg-blob blob-2"></div>
    <div class="bg-blob blob-3"></div>

{{-- ══ HEADER ══ --}}
<div class="pg-hd">
    <div>
        <h1>كشف حساب المريض</h1>
        <p>المعاملات المالية · مواعيد الأطباء · التقويم الشهري</p>
    </div>
    <div class="btn-row">
        <button class="btn">✉ إرسال بريد</button>
        <button class="btn dark-accent">🖨 طباعة الكشف</button>
    </div>
</div>

{{-- ══ 2-COLUMN MAIN GRID ══ --}}
<div class="g2-main">

    {{-- ─── RIGHT COLUMN (Wide): Patient + Financial + Chart + Transaction Table ─── --}}
    <div class="gcol-wide">

        {{-- Patient Info --}}
        <div class="card">
            <div class="card-hd">
                <h2>بيانات المريض</h2>
                <div class="btn-row">
                    <button class="btn sm soft">الملف الطبي</button>
                    <button class="btn sm teal">+ دفع جديد</button>
                </div>
            </div>
            <div class="pt-grid">
                <div class="pt-f">
                    <label>اسم المريض</label>
                    <span>{{ $latestPatient->full_name }}</span>
                </div>
                <div class="pt-f">
                    <label>حالة الحساب</label>
                    <span><span class="badge rose">مستحقات معلقة</span></span>
                </div>
                <div class="pt-f">
                    <label>تاريخ التقرير</label>
                    <span class="mono">{{ date('Y-m-d') }}</span>
                </div>
                <div class="pt-f">
                    <label>فترة العلاج</label>
                    <span>يناير – يوليو 2025</span>
                </div>
                <div class="pt-f" style="grid-column:span 2;">
                    <label>الاتصال</label>
                    <span class="mono">{{ $latestPatient->phone }}</span>
                    <span class="mono" style="font-size:11px;color:var(--muted);">{{ $latestPatient->email }}</span>
                </div>
                <div class="pt-f">
                    <label>رقم الملف</label>
                    <span class="mono" style="color:var(--teal);">#{{ $latestPatient->record_number }}</span>
                </div>
            </div>
        </div>

        {{-- Financial Summary --}}
        <div class="card">
            <div class="card-hd"><h2>الملخص المالي</h2></div>
            <div class="g2" style="margin-bottom:12px;">
                <div class="stat-box">
                    <div class="lbl">إجمالي الرسوم</div>
                    <div class="val">{{ $totalCharges }}</div>
                </div>
                <div class="stat-box">
                    <div class="lbl">إجمالي المدفوع</div>
                    <div class="val" style="color:var(--green);">{{ $totalPaid }}</div>
                </div>
                <div class="stat-box">
                    <div class="lbl">الرصيد المتبقي</div>
                    <div class="val" style="color:var(--rose);">{{ $outstandingBalance }}</div>
                </div>
                <div class="stat-box">
                    <div class="lbl">آخر دفعة</div>
                    <div class="val" style="font-size:13px;font-weight:700;margin-top:5px;">{{ $lastPaymentDate }}</div>
                </div>
            </div>
            <div class="prog">
                <div class="prog-hd">
                    <span>نسبة اكتمال السداد</span>
                    <span class="prog-pct">{{ $paymentCompletionPct }}%</span>
                </div>
                <div class="prog-track">
                    <div class="prog-fill" style="width:{{ $paymentCompletionPct }}%"></div>
                </div>
                <div class="prog-ft">
                    <span>المدفوع: {{ $totalPaid }}</span>
                    <span>المتبقي: {{ $outstandingBalance }}</span>
                </div>
            </div>
        </div>

        {{-- Monthly Chart --}}
        <div class="card">
            <div class="card-hd"><h2>الرسوم والمدفوعات الشهرية</h2></div>
            <div class="chart-leg">
                <div class="leg-i"><span class="leg-dot" style="background:var(--teal);"></span>رسوم</div>
                <div class="leg-i"><span class="leg-dot" style="background:var(--sky);"></span>مدفوعات</div>
            </div>
            <div class="chart-body">
                @foreach($chartData as $d)
                    @php $mx=1600; $ch=($d['charges']/$mx)*100; $ph=($d['payments']/$mx)*100; @endphp
                    <div class="chart-col">
                        <div class="bar-grp">
                            <div class="bar c" style="height:{{ $ch }}px;" title="رسوم: ${{ $d['charges'] }}"></div>
                            <div class="bar p" style="height:{{ $ph }}px;" title="مدفوع: ${{ $d['payments'] }}"></div>
                        </div>
                        <span class="chart-lbl">{{ $d['month'] }}</span>
                    </div>
                @endforeach
            </div>
        </div>

        {{-- TRANSACTION TABLE --}}
        <div class="card">
            <div class="card-hd">
                <h2>سجل المعاملات المالية (Transaction History)</h2>
                <span class="badge teal">{{ count($transactionsList) }} عملية</span>
            </div>
            <div class="tbl-wrap">
                <table class="mdc-tbl">
                    <thead>
                        <tr>
                            <th>التاريخ</th>
                            <th>الإجراء / الوصف</th>
                            <th>الرسوم</th>
                            <th>المدفوع</th>
                            <th>الرصيد المتبقي</th>
                            <th>طريقة الدفع</th>
                            <th>الحالة</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($transactionsList as $tx)
                            <tr>
                                <td class="mv" style="font-size:11px;">{{ $tx['date'] }}</td>
                                <td>{{ $tx['description'] }}</td>
                                <td class="mv rv">{{ $tx['charge'] }}</td>
                                <td class="mv gv">{{ $tx['payment'] }}</td>
                                <td class="mv">{{ $tx['balance'] }}</td>
                                <td style="color:var(--muted);">{{ $tx['method'] }}</td>
                                <td><span class="badge teal">{{ $tx['status'] }}</span></td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

    </div>

    {{-- ─── LEFT COLUMN (Narrow): Appointments + Calendar + Doctor Notes ─── --}}
    <div class="gcol-narrow">

        {{-- Doctor Appointments --}}
        <div class="card" style="height:fit-content;">
            @php
                $gradients = [
                    'linear-gradient(135deg,#0ea5e9,#38bdf8)',
                    'linear-gradient(135deg,#e11d48,#f43f5e)',
                    'linear-gradient(135deg,#8b5cf6,#a78bfa)',
                    'linear-gradient(135deg,#f59e0b,#fcd34d)',
                ];
            @endphp
            <div class="card-hd">
                <div>
                    <h2>مواعيد اليوم</h2>
                    <div class="hint">{{ now()->locale('ar')->isoFormat('dddd، D MMMM') }}</div>
                </div>
                <span class="badge teal">{{ count($appointmentsList) }} مواعد</span>
            </div>

            <div class="appt-list">
                @foreach($appointmentsList as $i => $appt)
                    @if($i > 0)<div class="appt-sep"></div>@endif
                    <div class="appt-item">
                        {{-- Doctor Photo with gradient fallback --}}
                        <img
                            class="appt-photo"
                            src="{{ $appt['photo'] }}"
                            alt="{{ $appt['doctor_name'] }}"
                            loading="lazy"
                            onerror="this.style.display='none';this.nextElementSibling.style.display='flex';"
                        >
                        <div class="appt-init" style="display:none;background:{{ $gradients[$i % 4] }};">
                            {{ $appt['initials'] }}
                        </div>

                        <div class="appt-info">
                            <div class="appt-name">{{ $appt['doctor_name'] }}</div>
                            <div class="appt-spec">{{ $appt['specialty'] }}</div>
                            <div class="appt-pat">👤 {{ $appt['patient_name'] }}</div>
                        </div>

                        <div class="appt-time">
                            <div class="t1">{{ $appt['time_from'] }}</div>
                            <div class="t2">{{ $appt['time_to'] }}</div>
                        </div>
                    </div>
                @endforeach
            </div>

            <button class="new-appt">
                <span style="font-size:18px;line-height:1;">+</span> موعد جديد
            </button>
        </div>

        {{-- Calendar --}}
        <div class="card">
            <div class="cal-nav">
                <div>
                    <div class="cal-mn">{{ $calMonthName }}</div>
                    <div class="cal-yr">{{ $calYear }}</div>
                </div>
                <div class="cal-arr-wrap">
                    <button class="cal-arr">‹</button>
                    <button class="cal-arr">›</button>
                </div>
            </div>

            <div class="cal-hdr">
                @foreach(['أح','إث','ثل','أر','خم','جم','سب'] as $d)
                    <span>{{ $d }}</span>
                @endforeach
            </div>

            <div class="cal-grid">
                @for($i = 0; $i < $calDayOfWeek; $i++)
                    <div class="cal-day empty"></div>
                @endfor

                @for($day = 1; $day <= $calDaysInMonth; $day++)
                    <div
                        class="cal-day {{ $day === $calToday ? 'today' : '' }} {{ in_array($day, $apptDatesThisMonth) ? 'has-appt' : '' }}"
                        :class="{ 'selected': selDay === {{ $day }} && {{ $day }} !== today }"
                        @click="selDay = {{ $day }}"
                        title="يوم {{ $day }}"
                    >{{ $day }}</div>
                @endfor
            </div>

            <div class="cal-legend">
                <div class="li"><span class="dot" style="background:var(--teal);"></span>اليوم</div>
                <div class="li"><span class="dot" style="background:var(--sky);"></span>موعد</div>
            </div>
        </div>

        {{-- Doctor Notes --}}
        <div class="card">
            <div class="card-hd"><h2>ملاحظات الأطباء</h2></div>
            @php
                $noteColors = [
                    'linear-gradient(135deg,#0ea5e9,#38bdf8)',
                    'linear-gradient(135deg,#8b5cf6,#a78bfa)',
                    'linear-gradient(135deg,#f59e0b,#fb923c)',
                ];
            @endphp
            <div class="notes-list">
                @foreach($doctorNotes as $i => $note)
                    <div class="note-item">
                        <div class="note-av" style="background:{{ $noteColors[$i % 3] }};">
                            {{ mb_substr($note['doctor_name'], 3, 1) }}
                        </div>
                        <div>
                            <div class="note-doc">{{ $note['doctor_name'] }}</div>
                            <div class="note-spec">{{ $note['specialty'] }}</div>
                            <p class="note-txt">{{ Str::limit($note['note'], 100) }}</p>
                        </div>
                    </div>
                    @if(!$loop->last)
                        <hr style="border:none;border-top:1px solid var(--border);margin:0 10px;">
                    @endif
                @endforeach
            </div>
        </div>

    </div>
</div>

</div>
</x-filament-panels::page>
</div>