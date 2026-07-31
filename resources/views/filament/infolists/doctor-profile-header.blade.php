@php
    $record = $getRecord();
    $avatarUrl = $record->avatar
        ? asset('storage/' . $record->avatar)
        : 'https://ui-avatars.com/api/?name=' . urlencode($record->full_name) . '&color=1D63B8&background=E6F0FA&size=200';
    $isActive = $record->is_active;
@endphp

<style>
    .doctor-hero {
        display: flex;
        align-items: center;
        gap: 28px;
        padding: 28px;
        background: linear-gradient(135deg, #1D63B8 0%, #123e85 100%);
        border-radius: 16px;
        margin-bottom: 4px;
        position: relative;
        overflow: hidden;
    }
    .doctor-hero::before {
        content: '';
        position: absolute;
        top: -40px;
        right: -40px;
        width: 180px;
        height: 180px;
        border-radius: 50%;
        background: rgba(255,255,255,0.06);
    }
    .doctor-hero::after {
        content: '';
        position: absolute;
        bottom: -60px;
        left: 40px;
        width: 220px;
        height: 220px;
        border-radius: 50%;
        background: rgba(255,255,255,0.04);
    }
    .doctor-hero-avatar {
        width: 100px;
        height: 100px;
        border-radius: 50%;
        object-fit: cover;
        border: 4px solid rgba(255,255,255,0.4);
        box-shadow: 0 8px 24px rgba(0,0,0,0.25);
        flex-shrink: 0;
        position: relative;
        z-index: 1;
    }
    .doctor-hero-info {
        flex: 1;
        position: relative;
        z-index: 1;
    }
    .doctor-hero-name {
        font-size: 22px;
        font-weight: 800;
        color: #ffffff;
        margin: 0 0 6px 0;
        font-family: 'Cairo', sans-serif;
    }
    .doctor-hero-specialty {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: rgba(255,255,255,0.18);
        color: #E6F0FA;
        font-size: 13px;
        font-weight: 600;
        padding: 4px 14px;
        border-radius: 20px;
        margin-bottom: 12px;
        backdrop-filter: blur(4px);
    }
    .doctor-hero-badges {
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
    }
    .doctor-hero-badge {
        display: flex;
        align-items: center;
        gap: 5px;
        color: rgba(255,255,255,0.7);
        font-size: 12px;
    }
    .doctor-hero-badge svg {
        width: 14px;
        height: 14px;
        opacity: 0.8;
    }
    .doctor-hero-status {
        position: absolute;
        top: 20px;
        left: 28px;
        display: flex;
        align-items: center;
        gap: 6px;
        font-size: 12px;
        font-weight: 700;
        padding: 5px 14px;
        border-radius: 20px;
        z-index: 1;
    }
    .status-active {
        background: rgba(16, 185, 129, 0.25);
        color: #6EE7B7;
        border: 1px solid rgba(16, 185, 129, 0.4);
    }
    .status-inactive {
        background: rgba(244, 63, 94, 0.2);
        color: #FDA4AF;
        border: 1px solid rgba(244, 63, 94, 0.3);
    }
    .status-dot {
        width: 7px;
        height: 7px;
        border-radius: 50%;
    }
    .status-dot-active { background: #10B981; }
    .status-dot-inactive { background: #F43F5E; }
    
    .info-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 16px;
        margin-top: 16px;
    }
    @media (max-width: 768px) {
        .info-grid { grid-template-columns: 1fr 1fr; }
        .doctor-hero { flex-direction: column; text-align: center; }
        .doctor-hero-badges { justify-content: center; }
    }
    .info-card {
        background: #ffffff;
        border: 1px solid #D2E4F5;
        border-radius: 12px;
        padding: 16px;
        display: flex;
        align-items: flex-start;
        gap: 12px;
    }
    .dark .info-card {
        background: #182235;
        border-color: #2D3748;
    }
    .info-card-icon {
        width: 36px;
        height: 36px;
        border-radius: 8px;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }
    .icon-blue { background: #EBF3FC; color: #1D63B8; }
    .icon-violet { background: #F5F3FF; color: #7C3AED; }
    .icon-emerald { background: #ECFDF5; color: #059669; }
    .icon-rose { background: #FFF1F2; color: #E11D48; }
    .icon-amber { background: #FFFBEB; color: #D97706; }
    .icon-sky { background: #F0F9FF; color: #0284C7; }
    .info-card-content {
        display: flex;
        flex-direction: column;
        gap: 2px;
        min-width: 0;
    }
    .info-card-label {
        font-size: 10px;
        text-transform: uppercase;
        letter-spacing: 0.06em;
        font-weight: 700;
        color: #A0AEC0;
        margin: 0;
    }
    .info-card-value {
        font-size: 14px;
        font-weight: 600;
        color: #0F2D4A;
        margin: 0;
        word-break: break-word;
    }
    .dark .info-card-value { color: #E2E8F0; }
    .info-card-value.empty {
        color: #CBD5E0;
        font-style: italic;
        font-weight: 400;
    }
</style>

<!-- بطاقة البروفايل الرئيسية -->
<div class="doctor-hero">
    <!-- شارة الحالة -->
    <div class="doctor-hero-status {{ $isActive ? 'status-active' : 'status-inactive' }}">
        <span class="status-dot {{ $isActive ? 'status-dot-active' : 'status-dot-inactive' }}"></span>
        {{ $isActive ? 'Active' : 'Inactive' }}
    </div>

    <!-- صورة الطبيب -->
    <img src="{{ $avatarUrl }}" alt="{{ $record->full_name }}" class="doctor-hero-avatar">

    <!-- معلومات الطبيب -->
    <div class="doctor-hero-info">
        <h2 class="doctor-hero-name">{{ $record->full_name }}</h2>

        @if($record->specialty)
        <div class="doctor-hero-specialty">
            <svg width="13" height="13" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
            {{ $record->specialty }}
        </div>
        @endif

        <div class="doctor-hero-badges">
            @if($record->phone)
            <div class="doctor-hero-badge">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                {{ $record->phone }}
            </div>
            @endif
            @if($record->email)
            <div class="doctor-hero-badge">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                {{ $record->email }}
            </div>
            @endif
            @if($record->license_number)
            <div class="doctor-hero-badge">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V8a2 2 0 00-2-2h-5m-4 0V5a2 2 0 114 0v1m-4 0a2 2 0 104 0m-5 8a2 2 0 100-4 2 2 0 000 4zm0 0c1.306 0 2.417.835 2.83 2M9 14a3.001 3.001 0 00-2.83 2M15 11h3m-3 4h2"/></svg>
                License: {{ $record->license_number }}
            </div>
            @endif
        </div>
    </div>
</div>

<!-- شبكة المعلومات التفصيلية -->
<div class="info-grid">
    <!-- رقم الهاتف -->
    <div class="info-card">
        <div class="info-card-icon icon-blue">
            <svg width="18" height="18" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
            </svg>
        </div>
        <div class="info-card-content">
            <p class="info-card-label">Phone Number</p>
            <p class="info-card-value {{ !$record->phone ? 'empty' : '' }}">{{ $record->phone ?: 'N/A' }}</p>
        </div>
    </div>

    <!-- البريد الإلكتروني -->
    <div class="info-card">
        <div class="info-card-icon icon-violet">
            <svg width="18" height="18" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
            </svg>
        </div>
        <div class="info-card-content">
            <p class="info-card-label">Email Address</p>
            <p class="info-card-value {{ !$record->email ? 'empty' : '' }}">{{ $record->email ?: 'N/A' }}</p>
        </div>
    </div>

    <!-- رقم الترخيص -->
    <div class="info-card">
        <div class="info-card-icon icon-emerald">
            <svg width="18" height="18" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V8a2 2 0 00-2-2h-5m-4 0V5a2 2 0 114 0v1m-4 0a2 2 0 104 0m-5 8a2 2 0 100-4 2 2 0 000 4zm0 0c1.306 0 2.417.835 2.83 2M9 14a3.001 3.001 0 00-2.83 2M15 11h3m-3 4h2"/>
            </svg>
        </div>
        <div class="info-card-content">
            <p class="info-card-label">License Number</p>
            <p class="info-card-value {{ !$record->license_number ? 'empty' : '' }}">{{ $record->license_number ?: 'N/A' }}</p>
        </div>
    </div>

    <!-- الحساب المرتبط -->
    <div class="info-card">
        <div class="info-card-icon icon-sky">
            <svg width="18" height="18" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z"/>
            </svg>
        </div>
        <div class="info-card-content">
            <p class="info-card-label">Linked Account</p>
            <p class="info-card-value {{ !$record->user?->email ? 'empty' : '' }}">{{ $record->user?->email ?: 'No login linked' }}</p>
        </div>
    </div>

    <!-- تاريخ الإضافة -->
    <div class="info-card">
        <div class="info-card-icon icon-amber">
            <svg width="18" height="18" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
            </svg>
        </div>
        <div class="info-card-content">
            <p class="info-card-label">Joined Since</p>
            <p class="info-card-value">{{ $record->created_at->format('d M Y') }}</p>
        </div>
    </div>

    <!-- الملاحظات -->
    <div class="info-card">
        <div class="info-card-icon icon-rose">
            <svg width="18" height="18" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
            </svg>
        </div>
        <div class="info-card-content">
            <p class="info-card-label">Internal Notes</p>
            <p class="info-card-value {{ !$record->notes ? 'empty' : '' }}" style="font-size: 12px; line-height: 1.5;">{{ $record->notes ?: 'No notes added' }}</p>
        </div>
    </div>
</div>
