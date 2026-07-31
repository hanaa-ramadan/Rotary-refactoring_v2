<x-filament-panels::page>
<style>
    @import url('https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700;900&display=swap');
    .dental-dashboard-view, .dental-dashboard-view * {
        font-family: 'Cairo', sans-serif !important;
        box-sizing: border-box;
    }
    .jaw-scroll-container {
        display: flex !important;
        flex-direction: row !important;
        flex-wrap: nowrap !important;
        overflow-x: auto !important;
        gap: 2px !important;
        padding: 10px 6px !important;
        width: 100% !important;
    }
    .jaw-scroll-container::-webkit-scrollbar { height: 5px; }
    .jaw-scroll-container::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 4px; }

    /* أنيميشن pulse للسن المحدد */
    @keyframes toothPulse {
        0%, 100% { filter: drop-shadow(0 0 3px rgba(37,99,235,0.4)); }
        50%       { filter: drop-shadow(0 0 7px rgba(37,99,235,0.7)); }
    }
    .tooth-selected svg { animation: toothPulse 1.8s ease-in-out infinite; }
    .hover-day:hover {
        background: #e2e8f0 !important;
        border-color: #cbd5e1 !important;
        transform: scale(1.02);
    }
    @media (max-width: 768px) {
        .responsive-border {
            border-left: none !important;
            border-bottom: 1px solid #f1f5f9 !important;
            padding-bottom: 20px !important;
        }
        .combined-card-padding {
            padding: 16px !important;
        }
        .bar-chart-container {
            height: 160px !important;
            flex: none !important;
        }
    }
    @media (min-width: 769px) {
        .responsive-border {
            border-left: 1px solid #f1f5f9 !important;
        }
        .bar-chart-container {
            flex: 1;
            min-height: 220px;
        }
    }

    /* ==========================================================================
       Dark Mode overrides for patient-page (overriding inline styles using !important)
       ========================================================================== */
    .dark .dental-dashboard-view {
        background: transparent !important;
    }

    /* 1. Panel Backgrounds and Borders */
    .dark div[style*="background:#ffffff"], 
    .dark div[style*="background: #ffffff"],
    .dark div[style*="background:#fff"],
    .dark div[style*="background: #fff"],
    .dark div[style*="background: #ffffff !important"],
    .dark div[style*="background:#ffffff !important"] {
        background: #111827 !important;
        border-color: #1f2937 !important;
    }
    
    .dark .combined-card-padding,
    .dark div[style*="background:#ffffff;border:1px solid #e2e8f0"],
    .dark div[style*="background:#ffffff;border:1px solid #e2e8f0;border-radius:16px;padding:16px"],
    .dark div[style*="background:#ffffff;border:1px solid #e2e8f0;border-radius:20px;padding:24px"],
    .dark div[style*="background:#ffffff;border:1px solid #e2e8f0;border-radius:16px;padding:24px"] {
        background: #111827 !important;
        border-color: #1f2937 !important;
        color: #f3f4f6 !important;
    }

    /* 2. Text Colors (converting dark navy #0F2D4A to light gray) */
    .dark *[style*="color:#0F2D4A"], 
    .dark *[style*="color: #0F2D4A"],
    .dark *[style*="color: #0f172a"],
    .dark *[style*="color:#0f172a"] {
        color: #f3f4f6 !important;
    }
    
    /* Sub-text details */
    .dark *[style*="color:#5C95D1"] {
        color: #60a5fa !important;
    }
    .dark *[style*="color:#334155"] {
        color: #cbd5e1 !important;
    }
    .dark *[style*="color:#64748b"] {
        color: #9ca3af !important;
    }

    /* 3. Dropdowns, Textareas, Inputs */
    .dark select[wire:model.live="selectedPatientId"] {
        background: #1f2937 !important;
        color: #f3f4f6 !important;
        border-color: #374151 !important;
    }
    .dark select[wire:model.live="selectedPatientId"] option {
        background: #1f2937 !important;
        color: #f3f4f6 !important;
    }
    .dark textarea[x-model="formNotes"] {
        background: #1f2937 !important;
        color: #f3f4f6 !important;
        border-color: #374151 !important;
    }

    /* 4. Tooth Status buttons (inactive state) */
    .dark button[style*="background:#fff"], 
    .dark button[style*="background: #fff"],
    .dark button[style*="background:#ffffff"], 
    .dark button[style*="background: #ffffff"] {
        background: #1f2937 !important;
        color: #cbd5e1 !important;
        border-color: #374151 !important;
    }

    /* 5. SVG / Teeth Display Overrides */
    /* Map Box inside Sidebar */
    .dark div[style*="background:#fff;border:1px solid #B4D3F2"] {
        background: #111827 !important;
        border-color: #1f2937 !important;
    }
    .dark svg path[stroke="#B4D3F2"] {
        stroke: #374151 !important;
    }
    .dark svg rect[stroke="#86B5E3"] {
        stroke: #1e40af !important;
    }
    .dark svg path[fill="#ffffff"], 
    .dark svg path[fill="#fff"] {
        fill: #1f2937 !important;
    }
    .dark svg rect[fill="#F5F9FD"] {
        fill: #111827 !important;
    }

    /* Dental Anatomy Arcs (2D Diagram) */
    .dark svg path[fill="#fbf9fc"] {
        fill: #1f2937 !important;
        stroke: #4b5563 !important;
    }
    .dark svg path[fill="#fbf9fc60"] {
        fill: #1f293760 !important;
        stroke: #4b556350 !important;
    }

    /* FDI Badge */
    .dark span[style*="background:#E6F0FA"] {
        background: #1e293b !important;
        color: #93c5fd !important;
    }

    /* 6. Jaw Scroll Container & Linear Line */
    .dark .jaw-scroll-container {
        background: #1e293b !important;
        border-color: #334155 !important;
    }
    
    .dark .jaw-scroll-container div[style*="background:#fff"],
    .dark .jaw-scroll-container div[style*="background: #fff"] {
        background: #111827 !important;
        border-color: #374151 !important;
    }
    
    .dark .jaw-scroll-container div[style*="background:#eff6ff"] {
        background: #1e3a8a !important;
        border-color: #3b82f6 !important;
    }

    .dark .jaw-scroll-container span[style*="color:#345E9C"] {
        color: #93c5fd !important;
    }
    
    .dark span[style*="color:#1D63B8"] {
        color: #3b82f6 !important;
    }

    /* 7. Bar chart background bars */
    .dark div[style*="background:#E6F0FA"] {
        background: #1e293b !important;
    }

    /* 8. Responsive / Grid borders */
    .dark .responsive-border {
        border-color: #1f2937 !important;
    }

    /* 9. Calendar card elements */
    .dark div[style*="border-bottom: 1px solid #f1f5f9"] {
        border-color: #1f2937 !important;
    }
    .dark button[style*="background: #fff"], 
    .dark button[style*="background:#fff"] {
        background: #1f2937 !important;
        border-color: #374151 !important;
        color: #f3f4f6 !important;
    }

    /* ==========================================================================
       Light Mode Contrast Override for Patient Header Card
       ========================================================================== */
    html:not(.dark) .patient-profile-header,
    html:not(.dark) .patient-profile-header * {
        color: #ffffff !important;
    }
    html:not(.dark) .patient-profile-header span,
    html:not(.dark) .patient-profile-header p {
        color: #e2e8f0 !important;
    }
    html:not(.dark) .patient-profile-header h2,
    html:not(.dark) .patient-profile-header strong,
    html:not(.dark) .patient-profile-header a {
        color: #ffffff !important;
    }
</style>

<div x-data="{
    teeth: @entangle('data.dental_chart').defer || {},
    selectedId: 25,
    formStatus: 'healthy',
    formNotes: '',
    activeSurfaces: [],

    // Calendar & Tabs state
    activeTab: 'chart',
    appointments: @js($appointments),
    currentYear: new Date().getFullYear(),
    currentMonth: new Date().getMonth(),
    selectedDateStr: null,
    days: [],

    init() {
        if (Object.keys(this.teeth).length === 0) {
            for (let i = 1; i <= 32; i++) {
                this.teeth[i] = { status: 'healthy', surfaces: [], notes: '' };
            }
            this.teeth[1]  = { status: 'removal',       surfaces: [], notes: '' };
            this.teeth[5]  = { status: 'periodontitis',  surfaces: [], notes: '' };
            this.teeth[12] = { status: 'caries',         surfaces: [], notes: '' };
            this.teeth[19] = { status: 'caries',         surfaces: [], notes: '' };
            this.teeth[21] = { status: 'surgery',        surfaces: [], notes: '' };
            this.teeth[25] = { status: 'implantation',   surfaces: ['Occlusal'], notes: 'تمت زراعة السن بنجاح بدون أدنى مضاعفات.' };
            this.teeth[32] = { status: 'removal',        surfaces: [], notes: '' };
        }
        this.syncSelected();
        this.generateCalendar();
    },

    prevMonth() {
        if (this.currentMonth === 0) {
            this.currentMonth = 11;
            this.currentYear--;
        } else {
            this.currentMonth--;
        }
        this.generateCalendar();
    },

    nextMonth() {
        if (this.currentMonth === 11) {
            this.currentMonth = 0;
            this.currentYear++;
        } else {
            this.currentMonth++;
        }
        this.generateCalendar();
    },

    generateCalendar() {
        const firstDayIndex = new Date(this.currentYear, this.currentMonth, 1).getDay();
        const totalDays = new Date(this.currentYear, this.currentMonth + 1, 0).getDate();
        const prevTotalDays = new Date(this.currentYear, this.currentMonth, 0).getDate();

        let daysArray = [];

        // Add previous month filler days
        for (let i = firstDayIndex; i > 0; i--) {
            const day = prevTotalDays - i + 1;
            const month = this.currentMonth === 0 ? 11 : this.currentMonth - 1;
            const year = this.currentMonth === 0 ? this.currentYear - 1 : this.currentYear;
            const dStr = `${year}-${String(month + 1).padStart(2, '0')}-${String(day).padStart(2, '0')}`;
            daysArray.push({
                day,
                isCurrentMonth: false,
                dateString: dStr,
                hasAppointment: this.checkAppointment(dStr)
            });
        }

        // Add current month days
        for (let i = 1; i <= totalDays; i++) {
            const dStr = `${this.currentYear}-${String(this.currentMonth + 1).padStart(2, '0')}-${String(i).padStart(2, '0')}`;
            daysArray.push({
                day: i,
                isCurrentMonth: true,
                dateString: dStr,
                hasAppointment: this.checkAppointment(dStr)
            });
        }

        // Fill remaining cells
        const totalCells = daysArray.length > 35 ? 42 : 35;
        const remainingCells = totalCells - daysArray.length;
        for (let i = 1; i <= remainingCells; i++) {
            const month = this.currentMonth === 11 ? 0 : this.currentMonth + 1;
            const year = this.currentMonth === 11 ? this.currentYear + 1 : this.currentYear;
            const dStr = `${year}-${String(month + 1).padStart(2, '0')}-${String(i).padStart(2, '0')}`;
            daysArray.push({
                day: i,
                isCurrentMonth: false,
                dateString: dStr,
                hasAppointment: this.checkAppointment(dStr)
            });
        }

        this.days = daysArray;
    },

    checkAppointment(dateStr) {
        return this.appointments.some(app => app.date === dateStr);
    },

    getAppointmentsForDate(dateStr) {
        if (!dateStr) return this.appointments;
        return this.appointments.filter(app => app.date === dateStr);
    },

    getMonthName() {
        const months = [
            'كانون الثاني (يناير)', 'شباط (فبراير)', 'آذار (مارس)',
            'نيسان (أبريل)', 'أيار (مايو)', 'حزيران (يونيو)',
            'تموز (يوليو)', 'آب (أغسطس)', 'أيلول (سبتمبر)',
            'تشرين الأول (أكتوبر)', 'تشرين الثاني (نوفمبر)', 'تشرين الآخر (ديسمبر)'
        ];
        return months[this.currentMonth] + ' ' + this.currentYear;
    },

    selectTooth(id) {
        this.selectedId = parseInt(id);
        this.syncSelected();
    },

    syncSelected() {
        let d = this.teeth[this.selectedId] || { status: 'healthy', surfaces: [], notes: '' };
        this.formStatus   = d.status;
        this.formNotes    = d.notes;
        this.activeSurfaces = [...d.surfaces];
    },

    toggleSurface(name) {
        if (this.activeSurfaces.includes(name))
            this.activeSurfaces = this.activeSurfaces.filter(s => s !== name);
        else
            this.activeSurfaces.push(name);
    },

    saveToothData() {
        this.teeth[this.selectedId] = {
            status: this.formStatus,
            surfaces: [...this.activeSurfaces],
            notes: this.formNotes
        };
        $wire.saveToothDetails();
    },

    /* ألوان الحالات — متطابقة مع tooth-svg.blade.php */
    statusColors: {
        healthy:       { crown:'#fbf9fc', root:'#fbf9fc60', stroke:'#94a3b8', rootStroke:'#cbd5e1' },
        caries:        { crown:'#fff1f2', root:'#fff1f260', stroke:'#f43f5e', rootStroke:'#fda4af' },
        implantation:  { crown:'#ede9fe', root:'#ede9fe60', stroke:'#8b5cf6', rootStroke:'#c4b5fd' },
        periodontitis: { crown:'#eff6ff', root:'#eff6ff60', stroke:'#3b82f6', rootStroke:'#93c5fd' },
        gingivitis:    { crown:'#fff7ed', root:'#fff7ed60', stroke:'#f97316', rootStroke:'#fdba74' },
        surgery:       { crown:'#ecfdf5', root:'#ecfdf560', stroke:'#10b981', rootStroke:'#6ee7b7' },
        periostitis:   { crown:'#f8fafc', root:'#f8fafc60', stroke:'#64748b', rootStroke:'#94a3b8' },
        removal:       { crown:'none',    root:'none',      stroke:'#cbd5e1', rootStroke:'#cbd5e1' },
    },

    getColor(id) {
        let st = (this.teeth[id] || {}).status || 'healthy';
        return this.statusColors[st] || this.statusColors.healthy;
    },

    getStatus(id) {
        return (this.teeth[id] || {}).status || 'healthy';
    },

    /* نوع السن لاختيار المسار الصحيح */
    toothClass(id) {
        if ([1,2,3,14,15,16,17,18,19,30,31,32].includes(id)) return 'molar';
        if ([4,5,12,13,20,21,28,29].includes(id))            return 'premolar';
        if ([6,11,22,27].includes(id))                       return 'canine';
        return 'incisor';
    },

    /* مسارات التاج العلوي */
    upperCrown(id) {
        let tc = this.toothClass(id);
        return {
            molar:    'M 11,44 C 11,46 9,50 9,54 C 9,58 11,66 14,68 C 16,69 18,65 20,65 C 22,65 24,69 26,68 C 29,66 31,58 31,54 C 31,50 29,46 29,44 C 25,46 15,46 11,44 Z',
            premolar: 'M 12,44 C 12,46 11,50 11,53 C 11,57 14,65 17,66 C 18,66 19,64 20,64 C 21,64 22,66 23,66 C 26,65 29,57 29,53 C 29,50 28,46 28,44 Z',
            canine:   'M 13,44 C 13,47 12,52 14,58 C 15,61 17,65 20,67 C 23,65 25,61 26,58 C 28,52 27,47 27,44 Z',
            incisor:  'M 13,44 C 13,47 12,52 13,58 C 14,62 17,64 20,64 C 23,64 26,62 27,58 C 28,52 27,47 27,44 Z',
        }[tc];
    },

    /* مسارات الجذر العلوي */
    upperRoot(id) {
        let tc = this.toothClass(id);
        return {
            molar:    'M 12,45 C 10,32 6,24 8,15 C 9,10 14,12 16,28 C 17,14 21,10 23,12 C 25,14 29,26 28,45 C 24,47 16,47 12,45 Z',
            premolar: 'M 13,45 C 11,30 14,18 16,14 C 18,14 21,25 21,30 C 22,22 25,18 26,18 C 27,18 29,32 27,45 Z',
            canine:   'M 14,45 C 13,32 17,12 20,6 C 23,12 27,32 26,45 Z',
            incisor:  'M 14,45 C 14,35 17,20 20,12 C 23,20 26,35 26,45 Z',
        }[tc];
    },

    /* مسارات التاج السفلي */
    lowerCrown(id) {
        let tc = this.toothClass(id);
        return {
            molar:    'M 11,36 C 11,34 9,30 9,26 C 9,22 11,14 14,12 C 16,11 18,15 20,15 C 22,15 24,11 26,12 C 29,14 31,22 31,26 C 31,30 29,34 29,36 C 25,34 15,34 11,36 Z',
            premolar: 'M 12,36 C 12,34 11,30 11,27 C 11,23 14,15 17,14 C 18,14 19,16 20,16 C 21,16 22,14 23,14 C 26,15 29,23 29,27 C 29,30 28,34 28,36 Z',
            canine:   'M 13,36 C 13,33 12,28 14,22 C 15,19 17,15 20,13 C 23,15 25,19 26,22 C 28,28 27,33 27,36 Z',
            incisor:  'M 13,36 C 13,33 12,28 13,22 C 14,18 17,16 20,16 C 23,16 26,18 27,22 C 28,28 27,33 27,36 Z',
        }[tc];
    },

    /* مسارات الجذر السفلي */
    lowerRoot(id) {
        let tc = this.toothClass(id);
        return {
            molar:    'M 12,35 C 10,48 7,56 9,68 C 10,72 14,70 16,56 C 17,68 21,72 23,68 C 25,64 29,48 28,35 C 24,33 16,33 12,35 Z',
            premolar: 'M 13,35 C 12,45 15,62 20,68 C 25,62 28,45 27,35 Z',
            canine:   'M 14,35 C 13,48 17,68 20,76 C 23,68 27,48 26,35 Z',
            incisor:  'M 15,35 C 14,45 17,58 20,66 C 23,58 26,45 25,35 Z',
        }[tc];
    },

    getStatusCount(status) {
        return Object.values(this.teeth).filter(t => t.status === status).length;
    },
    getStatusPercentage(status) {
        return Math.round((this.getStatusCount(status) / 32) * 100);
    },

    getToothName(id) {
        const names = {
            1:'الرحى الثالثة العلوية اليمنى',2:'الرحى الثانية العلوية اليمنى',3:'الرحى الأولى العلوية اليمنى',
            4:'الضاحك الثاني العلوي الأيمن',5:'الضاحك الأول العلوي الأيمن',6:'الناب العلوي الأيمن',
            7:'القاطع الجانبي العلوي الأيمن',8:'القاطع المركزي العلوي الأيمن',
            9:'القاطع المركزي العلوي الأيسر',10:'القاطع الجانبي العلوي الأيسر',11:'الناب العلوي الأيسر',
            12:'الضاحك الأول العلوي الأيسر',13:'الضاحك الثاني العلوي الأيسر',
            14:'الرحى الأولى العلوية اليسرى',15:'الرحى الثانية العلوية اليسرى',16:'الرحى الثالثة العلوية اليسرى',
            17:'الرحى الثالثة السفلية اليسرى',18:'الرحى الثانية السفلية اليسرى',19:'الرحى الأولى السفلية اليسرى',
            20:'الضاحك الثاني السفلي الأيسر',21:'الضاحك الأول السفلي الأيسر',22:'الناب السفلي الأيسر',
            23:'القاطع الجانبي السفلي الأيسر',24:'القاطع المركزي السفلي الأيسر',
            25:'القاطع المركزي السفلي الأيمن',26:'القاطع الجانبي السفلي الأيمن',27:'الناب السفلي الأيمن',
            28:'الضاحك الأول السفلي الأيمن',29:'الضاحك الثاني السفلي الأيمن',
            30:'الرحى الأولى السفلية اليمنى',31:'الرحى الثانية السفلية اليمنى',32:'الرحى الثالثة السفلية اليمنى',
        };
        return names[id] || 'سن #' + id;
    },

    getFDI(id) {
        /* Universal → FDI تقريبي */
        const map = {
            1:18,2:17,3:16,4:15,5:14,6:13,7:12,8:11,
            9:21,10:22,11:23,12:24,13:25,14:26,15:27,16:28,
            17:38,18:37,19:36,20:35,21:34,22:33,23:32,24:31,
            25:41,26:42,27:43,28:44,29:45,30:46,31:47,32:48
        };
        return 'FDI ' + (map[id] || id);
    },

    statusLabel(st) {
        const l = {
            healthy:'سليم',caries:'تسوس نشط',implantation:'زراعة السن',
            periodontitis:'التهاب دواعم السن',gingivitis:'التهاب اللثة',
            surgery:'جراحة اللثة/السن',periostitis:'التهاب السمحاق',removal:'مخلوع / مفقود'
        };
        return l[st] || st;
    },

    statusBtnStyle(st) {
        const colors = {
            healthy:'#22c55e', caries:'#f43f5e', implantation:'#8b5cf6',
            periodontitis:'#3b82f6', gingivitis:'#f97316',
            surgery:'#10b981', periostitis:'#64748b', removal:'#94a3b8'
        };
        let c = colors[st] || '#94a3b8';
        if (this.formStatus === st)
            return `background:${c};color:#fff;border-color:${c};font-weight:700;`;
        return `background:#fff;color:#334155;border-color:#e2e8f0;`;
    }

}" class="dental-dashboard-view" style="display:flex;flex-direction:column;gap:24px;width:100%;direction:rtl;background:transparent;padding:4px;border-radius:16px;min-height:100vh;">

    {{-- ============ PATIENT PROFILE CARD (TOP AREA) ============ --}}
    @if($patient && isset($patient['id']) && $patient['id'])
    <div class="patient-profile-header" style="background: linear-gradient(135deg, #0F2D4A 0%, #153B61 100%); border-radius: 20px; padding: 24px; box-shadow: 0 10px 25px -5px rgba(15, 45, 74, 0.15), 0 8px 10px -6px rgba(15, 45, 74, 0.15); border: 1px solid rgba(255, 255, 255, 0.08); display: flex; flex-direction: column; gap: 20px; color: #fff; overflow: hidden; position: relative;">
        <!-- Background decorative elements -->
        <div style="position: absolute; top: -50px; left: -50px; width: 150px; height: 150px; background: rgba(29, 99, 184, 0.15); border-radius: 50%; filter: blur(40px); pointer-events: none;"></div>
        <div style="position: absolute; bottom: -50px; right: -50px; width: 200px; height: 200px; background: rgba(16, 185, 129, 0.1); border-radius: 50%; filter: blur(50px); pointer-events: none;"></div>

        <!-- Upper Row: Avatar, Name, and Vital Actions -->
        <div style="display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 16px;">
            <div style="display: flex; align-items: center; gap: 18px;">
                <!-- Avatar with Initials -->
                <div style="width: 72px; height: 72px; background: linear-gradient(135deg, #1D63B8 0%, #3b82f6 100%); border-radius: 18px; display: flex; align-items: center; justify-content: center; font-size: 26px; font-weight: 800; color: #fff; box-shadow: 0 4px 12px rgba(29, 99, 184, 0.3); border: 2px solid rgba(255, 255, 255, 0.2);">
                    {{ mb_substr($patient['fullName'], 0, 1) }}
                </div>
                <div>
                    <div style="display: flex; align-items: center; gap: 8px; flex-wrap: wrap;">
                        <h2 style="margin: 0; font-size: 22px; font-weight: 800; letter-spacing: -0.5px; color: #fff;">{{ $patient['fullName'] }}</h2>
                        <span style="background: rgba(255, 255, 255, 0.15); padding: 2px 10px; border-radius: 20px; font-size: 11px; font-weight: 700; border: 1px solid rgba(255, 255, 255, 0.1);">
                            رقم الملف: {{ $patient['recordNumber'] ?: 'تلقائي' }}
                        </span>
                        @if($patient['gender'])
                        <span style="background: rgba(255, 255, 255, 0.1); padding: 2px 10px; border-radius: 20px; font-size: 11px; font-weight: 600;">
                            {{ $patient['gender'] === 'male' ? '👨 ذكر' : '👩 أنثى' }}
                        </span>
                        @endif
                    </div>
                    <p style="margin: 4px 0 0 0; font-size: 13px; color: #cbd5e1; display: flex; align-items: center; gap: 6px;">
                        <span> عمر المريض: <strong>{{ $patient['age'] ?: 'غير محدد' }} سنة</strong></span>
                        @if($patient['bloodType'])
                        <span style="color: #94a3b8;">|</span>
                        <span>فصيلة الدم: <strong style="color: #ef4444;">{{ $patient['bloodType'] }}</strong></span>
                        @endif
                    </p>
                </div>
            </div>

            <!-- Financial Summary / Balance Widget & Full Profile Link -->
            <div style="display: flex; align-items: center; gap: 12px; flex-wrap: wrap;">
                <a href="{{ route('filament.admin.resources.patients.edit', ['record' => $patient['id']]) }}" 
                   style="background: #10b981; color: #fff; font-size: 13px; font-weight: 700; padding: 12px 20px; border-radius: 16px; text-decoration: none; display: flex; align-items: center; gap: 8px; box-shadow: 0 4px 12px rgba(16, 185, 129, 0.25); border: 1px solid rgba(255,255,255,0.1); height: 48px; align-items: center;">
                    📄 الملف الطبي العام (الوصفات/المدفوعات)
                </a>

                <div style="background: rgba(255, 255, 255, 0.05); border: 1px solid rgba(255, 255, 255, 0.1); padding: 6px 20px; border-radius: 16px; min-width: 150px; text-align: left; height: 48px; display: flex; flex-direction: column; justify-content: center;">
                    <span style="font-size: 10px; color: #cbd5e1; display: block; text-align: right;">الرصيد المالي</span>
                    <div style="font-size: 18px; font-weight: 900; margin-top: 2px; text-align: right; color: {{ $patient['balance'] < 0 ? '#10b981' : ($patient['balance'] > 0 ? '#ef4444' : '#fff') }}">
                        {{ \App\Support\Money::format($patient['balance']) }}
                    </div>
                </div>
            </div>
        </div>

        <!-- Lower Row: Quick Details Grid -->
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 14px; border-top: 1px solid rgba(255, 255, 255, 0.08); padding-top: 16px;">
            <div style="display: flex; align-items: center; gap: 8px;">
                <span style="font-size: 16px;">📞</span>
                <div>
                    <span style="font-size: 10px; color: #a1a1aa; display: block;">رقم الهاتف</span>
                    <a href="tel:{{ $patient['phone'] }}" style="font-size: 13px; font-weight: 600; color: #fff; text-decoration: none;">{{ $patient['phone'] ?: 'N/A' }}</a>
                </div>
            </div>
            @if($patient['secondaryPhone'])
            <div style="display: flex; align-items: center; gap: 8px;">
                <span style="font-size: 16px;">📱</span>
                <div>
                    <span style="font-size: 10px; color: #a1a1aa; display: block;">الهاتف البديل</span>
                    <a href="tel:{{ $patient['secondaryPhone'] }}" style="font-size: 13px; font-weight: 600; color: #fff; text-decoration: none;">{{ $patient['secondaryPhone'] }}</a>
                </div>
            </div>
            @endif
            <div style="display: flex; align-items: center; gap: 8px;">
                <span style="font-size: 16px;">🛡️</span>
                <div>
                    <span style="font-size: 10px; color: #a1a1aa; display: block;">الشركة الضامنة (التأمين)</span>
                    <span style="font-size: 13px; font-weight: 600;">{{ $patient['insurance'] ?: 'بدون تأمين' }}</span>
                </div>
            </div>
            @if($patient['email'])
            <div style="display: flex; align-items: center; gap: 8px;">
                <span style="font-size: 16px;">📧</span>
                <div style="overflow: hidden; text-overflow: ellipsis; white-space: nowrap; max-width: 100%;">
                    <span style="font-size: 10px; color: #a1a1aa; display: block;">البريد الإلكتروني</span>
                    <span style="font-size: 13px; font-weight: 600;">{{ $patient['email'] }}</span>
                </div>
            </div>
            @endif
            @if($patient['address'])
            <div style="display: flex; align-items: center; gap: 8px;">
                <span style="font-size: 16px;">📍</span>
                <div>
                    <span style="font-size: 10px; color: #a1a1aa; display: block;">العنوان الإقيمي</span>
                    <span style="font-size: 13px; font-weight: 600;">{{ $patient['address'] }}</span>
                </div>
            </div>
            @endif
        </div>
    </div>
    @else
    <div style="background: linear-gradient(135deg, #0F2D4A 0%, #153B61 100%); border-radius: 20px; padding: 40px 24px; text-align: center; color: #fff; display: flex; flex-direction: column; align-items: center; justify-content: center; gap: 16px; width: 100%; max-width: 100%; margin: 0 0 24px 0; box-shadow: 0 10px 25px rgba(15, 45, 74, 0.15); border: 1px solid rgba(255, 255, 255, 0.08); position: relative; overflow: hidden; min-height: 250px;">
        <div style="position: absolute; top: -50px; left: -50px; width: 150px; height: 150px; background: rgba(29, 99, 184, 0.15); border-radius: 50%; filter: blur(40px); pointer-events: none;"></div>
        <span style="font-size: 48px;">👤</span>
        <h3 style="margin: 0; font-size: 20px; font-weight: 800; color: #ffffff !important;">لم يتم اختيار مريض بعد</h3>
        <p style="margin: 0; font-size: 13px; color: #e2e8f0 !important; max-width: 400px; line-height: 1.6;">يرجى البحث واختيار مريض من القائمة أدناه لفتح ملفه الطبي الذكي ومخطط الأسنان وجدول مواعيده:</p>
        
        <div style="width: 100%; max-width: 320px; margin-top: 8px;">
            <select wire:model.live="selectedPatientId" style="width: 100%; padding: 12px; border-radius: 12px; border: 1px solid #cbd5e1; background: #ffffff !important; color: #0F2D4A !important; font-family: 'Cairo', sans-serif; font-size: 14px; font-weight: 800; cursor: pointer; outline: none; text-align: center; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.1);">
                <option value="" style="color: #0F2D4A;">🔍 ابحث أو اختر مريضاً...</option>
                @foreach($patientOptions as $id => $name)
                    <option value="{{ $id }}" style="color: #0F2D4A;">{{ $name }}</option>
                @endforeach
            </select>
        </div>
    </div>
    @endif

    {{-- ============ TAB CONTENT 1: SMART DENTAL CHART ============ --}}
    <div x-show="activeTab === 'chart'" style="display: flex; flex-direction: column; gap: 20px; width: 100%; flex: 1;">

    {{-- ============ ROW 1: SIDEBAR + DENTAL CHART ============ --}}
    <div style="display:flex;flex-direction:row;gap:20px;flex-wrap:wrap;width:100%;align-items:flex-start;">

        {{-- ---- SIDEBAR ---- --}}
        <div style="flex:1;min-width:300px;max-width:360px;display:flex;flex-direction:column;gap:14px;">

            {{-- اسم السن --}}
            <div style="background:#ffffff;border:1px solid #e2e8f0;border-radius:16px;padding:16px;box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05), 0 2px 4px -1px rgba(0, 0, 0, 0.03);">
                <span style="font-size:11px;color:#5C95D1;display:block;margin-bottom:4px;">التصنيف والوضع التشريحي</span>
                <h4 style="margin:0;font-size:15px;font-weight:700;color:#0F2D4A;" x-text="getToothName(selectedId)"></h4>
                <div style="display:flex;gap:8px;margin-top:8px;font-size:11px;">
                    <span style="background:#E6F0FA;padding:2px 8px;border-radius:6px;color:#0F2D4A;">السن: <strong x-text="selectedId"></strong></span>
                    <span style="background:#1D63B8;color:#fff;padding:2px 8px;border-radius:6px;" x-text="getFDI(selectedId)"></span>
                    <span style="padding:2px 8px;border-radius:6px;font-weight:600;"
                          :style="`background:${(statusColors[formStatus]||statusColors.healthy).stroke}22;color:${(statusColors[formStatus]||statusColors.healthy).stroke};`"
                          x-text="statusLabel(formStatus)"></span>
                </div>
            </div>

            {{-- مقطع تسطح السطوح الخمسة --}}
            <div style="background:#ffffff;border:1px solid #e2e8f0;border-radius:16px;padding:16px;box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05), 0 2px 4px -1px rgba(0, 0, 0, 0.03);">
                <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:10px;">
                    <h5 style="margin:0;font-size:13px;font-weight:700;color:#0F2D4A;">مقطع تسطح الخمسة (SURFACE MAP)</h5>
                    <span style="font-size:11px;background:#e0f2fe;color:#1D63B8;padding:2px 6px;border-radius:6px;"
                          x-text="activeSurfaces.length > 0 ? 'تم تحديد ' + activeSurfaces.length + ' أسطح' : 'كافة أجزاء السن سليمة'"></span>
                </div>
                <div style="background:#fff;border:1px solid #B4D3F2;border-radius:12px;padding:16px;display:flex;justify-content:center;">
                    <div style="width:110px;height:110px;">
                        <svg viewBox="0 0 100 100" style="width:110px;height:110px;display:block;">
                            <path d="M 0,0 L 100,0 L 72,28 L 28,28 Z" @click="toggleSurface('Buccal')" :fill="activeSurfaces.includes('Buccal') ? '#f43f5e' : '#ffffff'" stroke="#B4D3F2" stroke-width="1.2" style="cursor:pointer;transition:fill .2s;" />
                            <path d="M 100,0 L 100,100 L 72,72 L 72,28 Z" @click="toggleSurface('Distal')" :fill="activeSurfaces.includes('Distal') ? '#f43f5e' : '#ffffff'" stroke="#B4D3F2" stroke-width="1.2" style="cursor:pointer;transition:fill .2s;" />
                            <path d="M 0,100 L 100,100 L 72,72 L 28,72 Z" @click="toggleSurface('Lingual')" :fill="activeSurfaces.includes('Lingual') ? '#f43f5e' : '#ffffff'" stroke="#B4D3F2" stroke-width="1.2" style="cursor:pointer;transition:fill .2s;" />
                            <path d="M 0,0 L 0,100 L 28,72 L 28,28 Z" @click="toggleSurface('Mesial')" :fill="activeSurfaces.includes('Mesial') ? '#f43f5e' : '#ffffff'" stroke="#B4D3F2" stroke-width="1.2" style="cursor:pointer;transition:fill .2s;" />
                            <rect x="28" y="28" width="44" height="44" @click="toggleSurface('Occlusal')" :fill="activeSurfaces.includes('Occlusal') ? '#f43f5e' : '#F5F9FD'" stroke="#86B5E3" stroke-width="1.2" style="cursor:pointer;transition:fill .2s;" />
                        </svg>
                    </div>
                </div>
            </div>

            {{-- أزرار الحالة + ملاحظات + حفظ --}}
            <div style="background:#ffffff;border:1px solid #e2e8f0;border-radius:16px;padding:16px;display:flex;flex-direction:column;gap:12px;box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05), 0 2px 4px -1px rgba(0, 0, 0, 0.03);">
                <label style="font-size:12px;font-weight:700;color:#0F2D4A;margin-bottom:2px;">تعديل التشخيص والوضعية السريرية</label>
                <div style="display:grid;grid-template-columns:1fr 1fr;gap:6px;">
                    @foreach(['healthy','caries','implantation','periodontitis','gingivitis','surgery','periostitis','removal'] as $st)
                    <button type="button" @click="formStatus = '{{ $st }}'"
                        :style="statusBtnStyle('{{ $st }}')"
                        style="padding:8px;font-size:11px;border-radius:8px;text-align:right;border:1px solid;transition:all .2s;cursor:pointer;">
                        {{ ['healthy'=>'🟢 سليم','caries'=>'🔴 تسوس','implantation'=>'🟣 زراعة','periodontitis'=>'🔵 دواعم','gingivitis'=>'🟠 لثة','surgery'=>'🩺 جراحة','periostitis'=>'⚫ سمحاق','removal'=>'✖ مخلوع'][$st] }}
                    </button>
                    @endforeach
                </div>
                <div>
                    <label style="font-size:12px;font-weight:700;color:#0F2D4A;margin-bottom:4px;display:block;">ملاحظات الطبيب المعالج</label>
                    <textarea x-model="formNotes" rows="3" style="width:100%;font-size:12px;border:1px solid #B4D3F2;border-radius:8px;padding:8px;background:#fff;color:#0F2D4A;resize:none;" placeholder="اكتب الملاحظات التشخيصية للمريض هنا..."></textarea>
                </div>
                <button @click="saveToothData" type="button" style="width:100%;background:#1D63B8;color:#fff;font-weight:700;font-size:13px;padding:12px;border:none;border-radius:12px;cursor:pointer;">
                    💾 حفظ تفاصيل وتعديلات السن
                </button>
                <button @click="$wire.mountAction('startSession')" type="button" style="width:100%;background:#4f46e5;color:#fff;font-weight:700;font-size:13px;padding:12px;border:none;border-radius:12px;cursor:pointer;margin-top:4px;">
                    ⚡ بدء جلسة علاجية جديدة
                </button>
                <button @click="$wire.mountAction('createProcedure', { toothId: selectedId })" type="button" style="width:100%;background:#0d9488;color:#fff;font-weight:700;font-size:13px;padding:12px;border:none;border-radius:12px;cursor:pointer;margin-top:4px;">
                    ➕ إضافة إجراء علاجي للسن
                </button>
            </div>
        </div>

        {{-- ---- COMBINED DENTAL CHART ---- --}}
        <div class="combined-card-padding" style="flex:3.5;min-width:65%;background:#ffffff;border:1px solid #e2e8f0;border-radius:20px;padding:24px;display:flex;flex-direction:column;gap:20px;box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05), 0 2px 4px -1px rgba(0, 0, 0, 0.03);overflow:hidden;">
            
            <div style="border-bottom:1px solid #e2e8f0;padding-bottom:12px;margin-bottom:4px;">
                <h3 style="margin:0;font-size:16px;font-weight:800;color:#0F2D4A;">🩺 لوحة تشخيص وجراحة الفم والأسنان المتكاملة</h3>
                <p style="margin:2px 0 0 0;font-size:11px;color:#5C95D1;">مخطط عيادي تفاعلي ثنائي الأبعاد يدمج القوس التشريحي وعظام الفك مع التوزيع الخطي للأسنان</p>
            </div>

            <!-- Side-by-Side Flex Container -->
            <div style="display:flex;flex-direction:row;gap:24px;flex-wrap:wrap;width:100%;align-items:center;justify-content:center;">
                
                <!-- Left: Circular Arch Map -->
                <div class="responsive-border" style="flex:1;min-width:280px;max-width:310px;display:flex;flex-direction:column;align-items:center;justify-content:center;padding:10px;direction:rtl;width:100%;">
                    <div style="width:100%;text-align:right;margin-bottom:10px;">
                        <h4 style="margin:0 0 2px 0;font-size:13px;font-weight:800;color:#0f172a;">مخطط بنية الفك وعظام الأسنان الهيكلي</h4>
                        <p style="margin:0;font-size:10px;font-weight:600;color:#64748b;">توزيع هندسي متماثل يعكس بنية الفكين</p>
                    </div>
                    <div style="position:relative;width:100%;max-width:310px;aspect-ratio:310/370;">
                        <svg viewBox="0 0 310 370" style="width:100%;height:100%;overflow:visible;">

                    <path d="M 37.0,145 A 118,95 0 0,1 273.0,145" fill="none" stroke="#f1f5f9" stroke-width="2" stroke-dasharray="4,4"/>
                    <path d="M 37.0,225 A 118,95 0 0,0 273.0,225" fill="none" stroke="#f1f5f9" stroke-width="2" stroke-dasharray="4,4"/>
                    <text x="155.0" y="157" text-anchor="middle" fill="#cbd5e1" font-size="9" font-weight="900" letter-spacing="1" style="user-select:none;">الفك العلوي</text>
                    <text x="155.0" y="217" text-anchor="middle" fill="#cbd5e1" font-size="9" font-weight="900" letter-spacing="1" style="user-select:none;">الفك السفلي</text>
                    <g @click="selectTooth(1)" style="cursor:pointer;">
                        <line x1="37.4" y1="136.7" x2="49.4" y2="137.8" stroke="#e2e8f0" stroke-width="0.8"/>
                        <path d="M -8,-1 C -10,-9 -7,-17 -5,-22 C -3,-16 0,-13 0,-13 C 0,-13 3,-16 5,-22 C 7,-17 10,-9 8,-1 Z" transform="translate(37.4,136.7) rotate(275.0)"
                              :fill="getStatus(1)!=='healthy' ? statusColors[getStatus(1)]?.root||'#f8fafc80' : '#f8fafc80'"
                              :stroke="getStatus(1)!=='healthy' ? statusColors[getStatus(1)]?.rootStroke||'#cbd5e1' : '#cbd5e1'"
                              stroke-width="0.9"/>
                        <path d="M -9,0 C -9,2 -11,6 -11,10 C -11,15 -8,21 -4,23 C -2,23 0,19 0,19 C 0,19 2,23 4,23 C 8,21 11,15 11,10 C 11,6 9,2 9,0 C 5,1 -5,1 -9,0 Z" transform="translate(37.4,136.7) rotate(275.0)"
                              :fill="getStatus(1)==='healthy' ? '#ffffff' : statusColors[getStatus(1)]?.crown||'#ffffff'"
                              :stroke="selectedId===1 ? '#2563eb' : (getStatus(1)!=='healthy' ? statusColors[getStatus(1)]?.stroke||'#cbd5e1' : '#cbd5e1')"
                              :stroke-width="selectedId===1 ? '2' : '1'"/>
                        <circle cx="25.7" cy="131.2" r="3"
                                :fill="statusColors[getStatus(1)]?.stroke||'transparent'"
                                stroke="white" stroke-width="0.6"
                                x-show="getStatus(1)!=='healthy'&&getStatus(1)!=='removal'"/>
                        <text x="65.3" y="139.2" text-anchor="middle" dominant-baseline="middle"
                              :fill="selectedId===1?'#2563eb':'#94a3b8'"
                              :font-weight="selectedId===1?'800':'600'"
                              font-size="8" style="pointer-events:none;user-select:none;">1</text>
                    </g>
                    <g @click="selectTooth(2)" style="cursor:pointer;">
                        <line x1="41.8" y1="118.3" x2="53.3" y2="121.7" stroke="#e2e8f0" stroke-width="0.8"/>
                        <path d="M -8,-1 C -10,-9 -7,-17 -5,-22 C -3,-16 0,-13 0,-13 C 0,-13 3,-16 5,-22 C 7,-17 10,-9 8,-1 Z" transform="translate(41.8,118.3) rotate(286.3)"
                              :fill="getStatus(2)!=='healthy' ? statusColors[getStatus(2)]?.root||'#f8fafc80' : '#f8fafc80'"
                              :stroke="getStatus(2)!=='healthy' ? statusColors[getStatus(2)]?.rootStroke||'#cbd5e1' : '#cbd5e1'"
                              stroke-width="0.9"/>
                        <path d="M -9,0 C -9,2 -11,6 -11,10 C -11,15 -8,21 -4,23 C -2,23 0,19 0,19 C 0,19 2,23 4,23 C 8,21 11,15 11,10 C 11,6 9,2 9,0 C 5,1 -5,1 -9,0 Z" transform="translate(41.8,118.3) rotate(286.3)"
                              :fill="getStatus(2)==='healthy' ? '#ffffff' : statusColors[getStatus(2)]?.crown||'#ffffff'"
                              :stroke="selectedId===2 ? '#2563eb' : (getStatus(2)!=='healthy' ? statusColors[getStatus(2)]?.stroke||'#cbd5e1' : '#cbd5e1')"
                              :stroke-width="selectedId===2 ? '2' : '1'"/>
                        <circle cx="31.3" cy="110.6" r="3"
                                :fill="statusColors[getStatus(2)]?.stroke||'transparent'"
                                stroke="white" stroke-width="0.6"
                                x-show="getStatus(2)!=='healthy'&&getStatus(2)!=='removal'"/>
                        <text x="68.6" y="126.2" text-anchor="middle" dominant-baseline="middle"
                              :fill="selectedId===2?'#2563eb':'#94a3b8'"
                              :font-weight="selectedId===2?'800':'600'"
                              font-size="8" style="pointer-events:none;user-select:none;">2</text>
                    </g>
                    <g @click="selectTooth(3)" style="cursor:pointer;">
                        <line x1="50.5" y1="100.9" x2="61.1" y2="106.5" stroke="#e2e8f0" stroke-width="0.8"/>
                        <path d="M -8,-1 C -10,-9 -7,-17 -5,-22 C -3,-16 0,-13 0,-13 C 0,-13 3,-16 5,-22 C 7,-17 10,-9 8,-1 Z" transform="translate(50.5,100.9) rotate(297.7)"
                              :fill="getStatus(3)!=='healthy' ? statusColors[getStatus(3)]?.root||'#f8fafc80' : '#f8fafc80'"
                              :stroke="getStatus(3)!=='healthy' ? statusColors[getStatus(3)]?.rootStroke||'#cbd5e1' : '#cbd5e1'"
                              stroke-width="0.9"/>
                        <path d="M -9,0 C -9,2 -11,6 -11,10 C -11,15 -8,21 -4,23 C -2,23 0,19 0,19 C 0,19 2,23 4,23 C 8,21 11,15 11,10 C 11,6 9,2 9,0 C 5,1 -5,1 -9,0 Z" transform="translate(50.5,100.9) rotate(297.7)"
                              :fill="getStatus(3)==='healthy' ? '#ffffff' : statusColors[getStatus(3)]?.crown||'#ffffff'"
                              :stroke="selectedId===3 ? '#2563eb' : (getStatus(3)!=='healthy' ? statusColors[getStatus(3)]?.stroke||'#cbd5e1' : '#cbd5e1')"
                              :stroke-width="selectedId===3 ? '2' : '1'"/>
                        <circle cx="41.7" cy="91.3" r="3"
                                :fill="statusColors[getStatus(3)]?.stroke||'transparent'"
                                stroke="white" stroke-width="0.6"
                                x-show="getStatus(3)!=='healthy'&&getStatus(3)!=='removal'"/>
                        <text x="75.3" y="113.9" text-anchor="middle" dominant-baseline="middle"
                              :fill="selectedId===3?'#2563eb':'#94a3b8'"
                              :font-weight="selectedId===3?'800':'600'"
                              font-size="8" style="pointer-events:none;user-select:none;">3</text>
                    </g>
                    <g @click="selectTooth(4)" style="cursor:pointer;">
                        <line x1="63.3" y1="85.2" x2="72.6" y2="92.8" stroke="#e2e8f0" stroke-width="0.8"/>
                        <path d="M -5,-1 C -7,-9 -4,-17 -2,-22 C -1,-16 1,-16 2,-22 C 4,-17 7,-9 5,-1 Z" transform="translate(63.3,85.2) rotate(309.0)"
                              :fill="getStatus(4)!=='healthy' ? statusColors[getStatus(4)]?.root||'#f8fafc80' : '#f8fafc80'"
                              :stroke="getStatus(4)!=='healthy' ? statusColors[getStatus(4)]?.rootStroke||'#cbd5e1' : '#cbd5e1'"
                              stroke-width="0.9"/>
                        <path d="M -6,0 C -6,2 -8,6 -8,9 C -8,14 -5,20 -2,20 C -1,20 0,18 0,18 C 0,18 1,20 2,20 C 5,20 8,14 8,9 C 8,6 6,2 6,0 Z" transform="translate(63.3,85.2) rotate(309.0)"
                              :fill="getStatus(4)==='healthy' ? '#ffffff' : statusColors[getStatus(4)]?.crown||'#ffffff'"
                              :stroke="selectedId===4 ? '#2563eb' : (getStatus(4)!=='healthy' ? statusColors[getStatus(4)]?.stroke||'#cbd5e1' : '#cbd5e1')"
                              :stroke-width="selectedId===4 ? '2' : '1'"/>
                        <circle cx="56.6" cy="74.1" r="3"
                                :fill="statusColors[getStatus(4)]?.stroke||'transparent'"
                                stroke="white" stroke-width="0.6"
                                x-show="getStatus(4)!=='healthy'&&getStatus(4)!=='removal'"/>
                        <text x="85.1" y="102.8" text-anchor="middle" dominant-baseline="middle"
                              :fill="selectedId===4?'#2563eb':'#94a3b8'"
                              :font-weight="selectedId===4?'800':'600'"
                              font-size="8" style="pointer-events:none;user-select:none;">4</text>
                    </g>
                    <g @click="selectTooth(5)" style="cursor:pointer;">
                        <line x1="79.7" y1="71.9" x2="87.3" y2="81.1" stroke="#e2e8f0" stroke-width="0.8"/>
                        <path d="M -5,-1 C -7,-9 -4,-17 -2,-22 C -1,-16 1,-16 2,-22 C 4,-17 7,-9 5,-1 Z" transform="translate(79.7,71.9) rotate(320.3)"
                              :fill="getStatus(5)!=='healthy' ? statusColors[getStatus(5)]?.root||'#f8fafc80' : '#f8fafc80'"
                              :stroke="getStatus(5)!=='healthy' ? statusColors[getStatus(5)]?.rootStroke||'#cbd5e1' : '#cbd5e1'"
                              stroke-width="0.9"/>
                        <path d="M -6,0 C -6,2 -8,6 -8,9 C -8,14 -5,20 -2,20 C -1,20 0,18 0,18 C 0,18 1,20 2,20 C 5,20 8,14 8,9 C 8,6 6,2 6,0 Z" transform="translate(79.7,71.9) rotate(320.3)"
                              :fill="getStatus(5)==='healthy' ? '#ffffff' : statusColors[getStatus(5)]?.crown||'#ffffff'"
                              :stroke="selectedId===5 ? '#2563eb' : (getStatus(5)!=='healthy' ? statusColors[getStatus(5)]?.stroke||'#cbd5e1' : '#cbd5e1')"
                              :stroke-width="selectedId===5 ? '2' : '1'"/>
                        <circle cx="75.3" cy="59.6" r="3"
                                :fill="statusColors[getStatus(5)]?.stroke||'transparent'"
                                stroke="white" stroke-width="0.6"
                                x-show="getStatus(5)!=='healthy'&&getStatus(5)!=='removal'"/>
                        <text x="97.6" y="93.4" text-anchor="middle" dominant-baseline="middle"
                              :fill="selectedId===5?'#2563eb':'#94a3b8'"
                              :font-weight="selectedId===5?'800':'600'"
                              font-size="8" style="pointer-events:none;user-select:none;">5</text>
                    </g>
                    <g @click="selectTooth(6)" style="cursor:pointer;">
                        <line x1="99.0" y1="61.4" x2="104.7" y2="71.9" stroke="#e2e8f0" stroke-width="0.8"/>
                        <path d="M -4,-1 C -5,-10 -2,-20 0,-26 C 2,-20 5,-10 4,-1 Z" transform="translate(99.0,61.4) rotate(331.7)"
                              :fill="getStatus(6)!=='healthy' ? statusColors[getStatus(6)]?.root||'#f8fafc80' : '#f8fafc80'"
                              :stroke="getStatus(6)!=='healthy' ? statusColors[getStatus(6)]?.rootStroke||'#cbd5e1' : '#cbd5e1'"
                              stroke-width="0.9"/>
                        <path d="M -5,0 C -5,3 -7,8 -5,13 C -3,17 -1,20 0,21 C 1,20 3,17 5,13 C 7,8 5,3 5,0 Z" transform="translate(99.0,61.4) rotate(331.7)"
                              :fill="getStatus(6)==='healthy' ? '#ffffff' : statusColors[getStatus(6)]?.crown||'#ffffff'"
                              :stroke="selectedId===6 ? '#2563eb' : (getStatus(6)!=='healthy' ? statusColors[getStatus(6)]?.stroke||'#cbd5e1' : '#cbd5e1')"
                              :stroke-width="selectedId===6 ? '2' : '1'"/>
                        <circle cx="97.1" cy="48.5" r="3"
                                :fill="statusColors[getStatus(6)]?.stroke||'transparent'"
                                stroke="white" stroke-width="0.6"
                                x-show="getStatus(6)!=='healthy'&&getStatus(6)!=='removal'"/>
                        <text x="112.3" y="86.0" text-anchor="middle" dominant-baseline="middle"
                              :fill="selectedId===6?'#2563eb':'#94a3b8'"
                              :font-weight="selectedId===6?'800':'600'"
                              font-size="8" style="pointer-events:none;user-select:none;">6</text>
                    </g>
                    <g @click="selectTooth(7)" style="cursor:pointer;">
                        <line x1="120.5" y1="54.2" x2="124.0" y2="65.6" stroke="#e2e8f0" stroke-width="0.8"/>
                        <path d="M -4,-1 C -4,-10 -2,-19 0,-24 C 2,-19 4,-10 4,-1 Z" transform="translate(120.5,54.2) rotate(343.0)"
                              :fill="getStatus(7)!=='healthy' ? statusColors[getStatus(7)]?.root||'#f8fafc80' : '#f8fafc80'"
                              :stroke="getStatus(7)!=='healthy' ? statusColors[getStatus(7)]?.rootStroke||'#cbd5e1' : '#cbd5e1'"
                              stroke-width="0.9"/>
                        <path d="M -5,0 C -5,3 -6,8 -5,13 C -3,16 -1,18 0,18 C 1,18 3,16 5,13 C 6,8 5,3 5,0 Z" transform="translate(120.5,54.2) rotate(343.0)"
                              :fill="getStatus(7)==='healthy' ? '#ffffff' : statusColors[getStatus(7)]?.crown||'#ffffff'"
                              :stroke="selectedId===7 ? '#2563eb' : (getStatus(7)!=='healthy' ? statusColors[getStatus(7)]?.stroke||'#cbd5e1' : '#cbd5e1')"
                              :stroke-width="selectedId===7 ? '2' : '1'"/>
                        <circle cx="121.2" cy="41.2" r="3"
                                :fill="statusColors[getStatus(7)]?.stroke||'transparent'"
                                stroke="white" stroke-width="0.6"
                                x-show="getStatus(7)!=='healthy'&&getStatus(7)!=='removal'"/>
                        <text x="128.7" y="80.9" text-anchor="middle" dominant-baseline="middle"
                              :fill="selectedId===7?'#2563eb':'#94a3b8'"
                              :font-weight="selectedId===7?'800':'600'"
                              font-size="8" style="pointer-events:none;user-select:none;">7</text>
                    </g>
                    <g @click="selectTooth(8)" style="cursor:pointer;">
                        <line x1="143.3" y1="50.5" x2="144.5" y2="62.4" stroke="#e2e8f0" stroke-width="0.8"/>
                        <path d="M -4,-1 C -4,-10 -2,-19 0,-24 C 2,-19 4,-10 4,-1 Z" transform="translate(143.3,50.5) rotate(354.3)"
                              :fill="getStatus(8)!=='healthy' ? statusColors[getStatus(8)]?.root||'#f8fafc80' : '#f8fafc80'"
                              :stroke="getStatus(8)!=='healthy' ? statusColors[getStatus(8)]?.rootStroke||'#cbd5e1' : '#cbd5e1'"
                              stroke-width="0.9"/>
                        <path d="M -5,0 C -5,3 -6,8 -5,13 C -3,16 -1,18 0,18 C 1,18 3,16 5,13 C 6,8 5,3 5,0 Z" transform="translate(143.3,50.5) rotate(354.3)"
                              :fill="getStatus(8)==='healthy' ? '#ffffff' : statusColors[getStatus(8)]?.crown||'#ffffff'"
                              :stroke="selectedId===8 ? '#2563eb' : (getStatus(8)!=='healthy' ? statusColors[getStatus(8)]?.stroke||'#cbd5e1' : '#cbd5e1')"
                              :stroke-width="selectedId===8 ? '2' : '1'"/>
                        <circle cx="146.6" cy="37.9" r="3"
                                :fill="statusColors[getStatus(8)]?.stroke||'transparent'"
                                stroke="white" stroke-width="0.6"
                                x-show="getStatus(8)!=='healthy'&&getStatus(8)!=='removal'"/>
                        <text x="146.1" y="78.3" text-anchor="middle" dominant-baseline="middle"
                              :fill="selectedId===8?'#2563eb':'#94a3b8'"
                              :font-weight="selectedId===8?'800':'600'"
                              font-size="8" style="pointer-events:none;user-select:none;">8</text>
                    </g>
                    <g @click="selectTooth(9)" style="cursor:pointer;">
                        <line x1="166.7" y1="50.5" x2="165.5" y2="62.4" stroke="#e2e8f0" stroke-width="0.8"/>
                        <path d="M -4,-1 C -4,-10 -2,-19 0,-24 C 2,-19 4,-10 4,-1 Z" transform="translate(166.7,50.5) rotate(365.7)"
                              :fill="getStatus(9)!=='healthy' ? statusColors[getStatus(9)]?.root||'#f8fafc80' : '#f8fafc80'"
                              :stroke="getStatus(9)!=='healthy' ? statusColors[getStatus(9)]?.rootStroke||'#cbd5e1' : '#cbd5e1'"
                              stroke-width="0.9"/>
                        <path d="M -5,0 C -5,3 -6,8 -5,13 C -3,16 -1,18 0,18 C 1,18 3,16 5,13 C 6,8 5,3 5,0 Z" transform="translate(166.7,50.5) rotate(365.7)"
                              :fill="getStatus(9)==='healthy' ? '#ffffff' : statusColors[getStatus(9)]?.crown||'#ffffff'"
                              :stroke="selectedId===9 ? '#2563eb' : (getStatus(9)!=='healthy' ? statusColors[getStatus(9)]?.stroke||'#cbd5e1' : '#cbd5e1')"
                              :stroke-width="selectedId===9 ? '2' : '1'"/>
                        <circle cx="172.3" cy="38.8" r="3"
                                :fill="statusColors[getStatus(9)]?.stroke||'transparent'"
                                stroke="white" stroke-width="0.6"
                                x-show="getStatus(9)!=='healthy'&&getStatus(9)!=='removal'"/>
                        <text x="163.9" y="78.3" text-anchor="middle" dominant-baseline="middle"
                              :fill="selectedId===9?'#2563eb':'#94a3b8'"
                              :font-weight="selectedId===9?'800':'600'"
                              font-size="8" style="pointer-events:none;user-select:none;">9</text>
                    </g>
                    <g @click="selectTooth(10)" style="cursor:pointer;">
                        <line x1="189.5" y1="54.2" x2="186.0" y2="65.6" stroke="#e2e8f0" stroke-width="0.8"/>
                        <path d="M -4,-1 C -4,-10 -2,-19 0,-24 C 2,-19 4,-10 4,-1 Z" transform="translate(189.5,54.2) rotate(377.0)"
                              :fill="getStatus(10)!=='healthy' ? statusColors[getStatus(10)]?.root||'#f8fafc80' : '#f8fafc80'"
                              :stroke="getStatus(10)!=='healthy' ? statusColors[getStatus(10)]?.rootStroke||'#cbd5e1' : '#cbd5e1'"
                              stroke-width="0.9"/>
                        <path d="M -5,0 C -5,3 -6,8 -5,13 C -3,16 -1,18 0,18 C 1,18 3,16 5,13 C 6,8 5,3 5,0 Z" transform="translate(189.5,54.2) rotate(377.0)"
                              :fill="getStatus(10)==='healthy' ? '#ffffff' : statusColors[getStatus(10)]?.crown||'#ffffff'"
                              :stroke="selectedId===10 ? '#2563eb' : (getStatus(10)!=='healthy' ? statusColors[getStatus(10)]?.stroke||'#cbd5e1' : '#cbd5e1')"
                              :stroke-width="selectedId===10 ? '2' : '1'"/>
                        <circle cx="197.3" cy="43.8" r="3"
                                :fill="statusColors[getStatus(10)]?.stroke||'transparent'"
                                stroke="white" stroke-width="0.6"
                                x-show="getStatus(10)!=='healthy'&&getStatus(10)!=='removal'"/>
                        <text x="181.3" y="80.9" text-anchor="middle" dominant-baseline="middle"
                              :fill="selectedId===10?'#2563eb':'#94a3b8'"
                              :font-weight="selectedId===10?'800':'600'"
                              font-size="8" style="pointer-events:none;user-select:none;">10</text>
                    </g>
                    <g @click="selectTooth(11)" style="cursor:pointer;">
                        <line x1="211.0" y1="61.4" x2="205.3" y2="71.9" stroke="#e2e8f0" stroke-width="0.8"/>
                        <path d="M -4,-1 C -5,-10 -2,-20 0,-26 C 2,-20 5,-10 4,-1 Z" transform="translate(211.0,61.4) rotate(388.3)"
                              :fill="getStatus(11)!=='healthy' ? statusColors[getStatus(11)]?.root||'#f8fafc80' : '#f8fafc80'"
                              :stroke="getStatus(11)!=='healthy' ? statusColors[getStatus(11)]?.rootStroke||'#cbd5e1' : '#cbd5e1'"
                              stroke-width="0.9"/>
                        <path d="M -5,0 C -5,3 -7,8 -5,13 C -3,17 -1,20 0,21 C 1,20 3,17 5,13 C 7,8 5,3 5,0 Z" transform="translate(211.0,61.4) rotate(388.3)"
                              :fill="getStatus(11)==='healthy' ? '#ffffff' : statusColors[getStatus(11)]?.crown||'#ffffff'"
                              :stroke="selectedId===11 ? '#2563eb' : (getStatus(11)!=='healthy' ? statusColors[getStatus(11)]?.stroke||'#cbd5e1' : '#cbd5e1')"
                              :stroke-width="selectedId===11 ? '2' : '1'"/>
                        <circle cx="220.7" cy="52.7" r="3"
                                :fill="statusColors[getStatus(11)]?.stroke||'transparent'"
                                stroke="white" stroke-width="0.6"
                                x-show="getStatus(11)!=='healthy'&&getStatus(11)!=='removal'"/>
                        <text x="197.7" y="86.0" text-anchor="middle" dominant-baseline="middle"
                              :fill="selectedId===11?'#2563eb':'#94a3b8'"
                              :font-weight="selectedId===11?'800':'600'"
                              font-size="8" style="pointer-events:none;user-select:none;">11</text>
                    </g>
                    <g @click="selectTooth(12)" style="cursor:pointer;">
                        <line x1="230.3" y1="71.9" x2="222.7" y2="81.1" stroke="#e2e8f0" stroke-width="0.8"/>
                        <path d="M -5,-1 C -7,-9 -4,-17 -2,-22 C -1,-16 1,-16 2,-22 C 4,-17 7,-9 5,-1 Z" transform="translate(230.3,71.9) rotate(399.7)"
                              :fill="getStatus(12)!=='healthy' ? statusColors[getStatus(12)]?.root||'#f8fafc80' : '#f8fafc80'"
                              :stroke="getStatus(12)!=='healthy' ? statusColors[getStatus(12)]?.rootStroke||'#cbd5e1' : '#cbd5e1'"
                              stroke-width="0.9"/>
                        <path d="M -6,0 C -6,2 -8,6 -8,9 C -8,14 -5,20 -2,20 C -1,20 0,18 0,18 C 0,18 1,20 2,20 C 5,20 8,14 8,9 C 8,6 6,2 6,0 Z" transform="translate(230.3,71.9) rotate(399.7)"
                              :fill="getStatus(12)==='healthy' ? '#ffffff' : statusColors[getStatus(12)]?.crown||'#ffffff'"
                              :stroke="selectedId===12 ? '#2563eb' : (getStatus(12)!=='healthy' ? statusColors[getStatus(12)]?.stroke||'#cbd5e1' : '#cbd5e1')"
                              :stroke-width="selectedId===12 ? '2' : '1'"/>
                        <circle cx="241.5" cy="65.3" r="3"
                                :fill="statusColors[getStatus(12)]?.stroke||'transparent'"
                                stroke="white" stroke-width="0.6"
                                x-show="getStatus(12)!=='healthy'&&getStatus(12)!=='removal'"/>
                        <text x="212.4" y="93.4" text-anchor="middle" dominant-baseline="middle"
                              :fill="selectedId===12?'#2563eb':'#94a3b8'"
                              :font-weight="selectedId===12?'800':'600'"
                              font-size="8" style="pointer-events:none;user-select:none;">12</text>
                    </g>
                    <g @click="selectTooth(13)" style="cursor:pointer;">
                        <line x1="246.7" y1="85.2" x2="237.4" y2="92.8" stroke="#e2e8f0" stroke-width="0.8"/>
                        <path d="M -5,-1 C -7,-9 -4,-17 -2,-22 C -1,-16 1,-16 2,-22 C 4,-17 7,-9 5,-1 Z" transform="translate(246.7,85.2) rotate(411.0)"
                              :fill="getStatus(13)!=='healthy' ? statusColors[getStatus(13)]?.root||'#f8fafc80' : '#f8fafc80'"
                              :stroke="getStatus(13)!=='healthy' ? statusColors[getStatus(13)]?.rootStroke||'#cbd5e1' : '#cbd5e1'"
                              stroke-width="0.9"/>
                        <path d="M -6,0 C -6,2 -8,6 -8,9 C -8,14 -5,20 -2,20 C -1,20 0,18 0,18 C 0,18 1,20 2,20 C 5,20 8,14 8,9 C 8,6 6,2 6,0 Z" transform="translate(246.7,85.2) rotate(411.0)"
                              :fill="getStatus(13)==='healthy' ? '#ffffff' : statusColors[getStatus(13)]?.crown||'#ffffff'"
                              :stroke="selectedId===13 ? '#2563eb' : (getStatus(13)!=='healthy' ? statusColors[getStatus(13)]?.stroke||'#cbd5e1' : '#cbd5e1')"
                              :stroke-width="selectedId===13 ? '2' : '1'"/>
                        <circle cx="259.0" cy="81.0" r="3"
                                :fill="statusColors[getStatus(13)]?.stroke||'transparent'"
                                stroke="white" stroke-width="0.6"
                                x-show="getStatus(13)!=='healthy'&&getStatus(13)!=='removal'"/>
                        <text x="224.9" y="102.8" text-anchor="middle" dominant-baseline="middle"
                              :fill="selectedId===13?'#2563eb':'#94a3b8'"
                              :font-weight="selectedId===13?'800':'600'"
                              font-size="8" style="pointer-events:none;user-select:none;">13</text>
                    </g>
                    <g @click="selectTooth(14)" style="cursor:pointer;">
                        <line x1="259.5" y1="100.9" x2="248.9" y2="106.5" stroke="#e2e8f0" stroke-width="0.8"/>
                        <path d="M -8,-1 C -10,-9 -7,-17 -5,-22 C -3,-16 0,-13 0,-13 C 0,-13 3,-16 5,-22 C 7,-17 10,-9 8,-1 Z" transform="translate(259.5,100.9) rotate(422.3)"
                              :fill="getStatus(14)!=='healthy' ? statusColors[getStatus(14)]?.root||'#f8fafc80' : '#f8fafc80'"
                              :stroke="getStatus(14)!=='healthy' ? statusColors[getStatus(14)]?.rootStroke||'#cbd5e1' : '#cbd5e1'"
                              stroke-width="0.9"/>
                        <path d="M -9,0 C -9,2 -11,6 -11,10 C -11,15 -8,21 -4,23 C -2,23 0,19 0,19 C 0,19 2,23 4,23 C 8,21 11,15 11,10 C 11,6 9,2 9,0 C 5,1 -5,1 -9,0 Z" transform="translate(259.5,100.9) rotate(422.3)"
                              :fill="getStatus(14)==='healthy' ? '#ffffff' : statusColors[getStatus(14)]?.crown||'#ffffff'"
                              :stroke="selectedId===14 ? '#2563eb' : (getStatus(14)!=='healthy' ? statusColors[getStatus(14)]?.stroke||'#cbd5e1' : '#cbd5e1')"
                              :stroke-width="selectedId===14 ? '2' : '1'"/>
                        <circle cx="272.4" cy="99.2" r="3"
                                :fill="statusColors[getStatus(14)]?.stroke||'transparent'"
                                stroke="white" stroke-width="0.6"
                                x-show="getStatus(14)!=='healthy'&&getStatus(14)!=='removal'"/>
                        <text x="234.7" y="113.9" text-anchor="middle" dominant-baseline="middle"
                              :fill="selectedId===14?'#2563eb':'#94a3b8'"
                              :font-weight="selectedId===14?'800':'600'"
                              font-size="8" style="pointer-events:none;user-select:none;">14</text>
                    </g>
                    <g @click="selectTooth(15)" style="cursor:pointer;">
                        <line x1="268.2" y1="118.3" x2="256.7" y2="121.7" stroke="#e2e8f0" stroke-width="0.8"/>
                        <path d="M -8,-1 C -10,-9 -7,-17 -5,-22 C -3,-16 0,-13 0,-13 C 0,-13 3,-16 5,-22 C 7,-17 10,-9 8,-1 Z" transform="translate(268.2,118.3) rotate(433.7)"
                              :fill="getStatus(15)!=='healthy' ? statusColors[getStatus(15)]?.root||'#f8fafc80' : '#f8fafc80'"
                              :stroke="getStatus(15)!=='healthy' ? statusColors[getStatus(15)]?.rootStroke||'#cbd5e1' : '#cbd5e1'"
                              stroke-width="0.9"/>
                        <path d="M -9,0 C -9,2 -11,6 -11,10 C -11,15 -8,21 -4,23 C -2,23 0,19 0,19 C 0,19 2,23 4,23 C 8,21 11,15 11,10 C 11,6 9,2 9,0 C 5,1 -5,1 -9,0 Z" transform="translate(268.2,118.3) rotate(433.7)"
                              :fill="getStatus(15)==='healthy' ? '#ffffff' : statusColors[getStatus(15)]?.crown||'#ffffff'"
                              :stroke="selectedId===15 ? '#2563eb' : (getStatus(15)!=='healthy' ? statusColors[getStatus(15)]?.stroke||'#cbd5e1' : '#cbd5e1')"
                              :stroke-width="selectedId===15 ? '2' : '1'"/>
                        <circle cx="281.2" cy="119.1" r="3"
                                :fill="statusColors[getStatus(15)]?.stroke||'transparent'"
                                stroke="white" stroke-width="0.6"
                                x-show="getStatus(15)!=='healthy'&&getStatus(15)!=='removal'"/>
                        <text x="241.4" y="126.2" text-anchor="middle" dominant-baseline="middle"
                              :fill="selectedId===15?'#2563eb':'#94a3b8'"
                              :font-weight="selectedId===15?'800':'600'"
                              font-size="8" style="pointer-events:none;user-select:none;">15</text>
                    </g>
                    <g @click="selectTooth(16)" style="cursor:pointer;">
                        <line x1="272.6" y1="136.7" x2="260.6" y2="137.8" stroke="#e2e8f0" stroke-width="0.8"/>
                        <path d="M -8,-1 C -10,-9 -7,-17 -5,-22 C -3,-16 0,-13 0,-13 C 0,-13 3,-16 5,-22 C 7,-17 10,-9 8,-1 Z" transform="translate(272.6,136.7) rotate(445.0)"
                              :fill="getStatus(16)!=='healthy' ? statusColors[getStatus(16)]?.root||'#f8fafc80' : '#f8fafc80'"
                              :stroke="getStatus(16)!=='healthy' ? statusColors[getStatus(16)]?.rootStroke||'#cbd5e1' : '#cbd5e1'"
                              stroke-width="0.9"/>
                        <path d="M -9,0 C -9,2 -11,6 -11,10 C -11,15 -8,21 -4,23 C -2,23 0,19 0,19 C 0,19 2,23 4,23 C 8,21 11,15 11,10 C 11,6 9,2 9,0 C 5,1 -5,1 -9,0 Z" transform="translate(272.6,136.7) rotate(445.0)"
                              :fill="getStatus(16)==='healthy' ? '#ffffff' : statusColors[getStatus(16)]?.crown||'#ffffff'"
                              :stroke="selectedId===16 ? '#2563eb' : (getStatus(16)!=='healthy' ? statusColors[getStatus(16)]?.stroke||'#cbd5e1' : '#cbd5e1')"
                              :stroke-width="selectedId===16 ? '2' : '1'"/>
                        <circle cx="285.1" cy="140.1" r="3"
                                :fill="statusColors[getStatus(16)]?.stroke||'transparent'"
                                stroke="white" stroke-width="0.6"
                                x-show="getStatus(16)!=='healthy'&&getStatus(16)!=='removal'"/>
                        <text x="244.7" y="139.2" text-anchor="middle" dominant-baseline="middle"
                              :fill="selectedId===16?'#2563eb':'#94a3b8'"
                              :font-weight="selectedId===16?'800':'600'"
                              font-size="8" style="pointer-events:none;user-select:none;">16</text>
                    </g>
                    <g @click="selectTooth(17)" style="cursor:pointer;">
                        <line x1="37.4" y1="233.3" x2="49.4" y2="232.2" stroke="#e2e8f0" stroke-width="0.8"/>
                        <path d="M -8,1 C -10,9 -7,17 -5,22 C -3,16 0,13 0,13 C 0,13 3,16 5,22 C 7,17 10,9 8,1 Z" transform="translate(37.4,233.3) rotate(265.0)"
                              :fill="getStatus(17)!=='healthy' ? statusColors[getStatus(17)]?.root||'#f8fafc80' : '#f8fafc80'"
                              :stroke="getStatus(17)!=='healthy' ? statusColors[getStatus(17)]?.rootStroke||'#cbd5e1' : '#cbd5e1'"
                              stroke-width="0.9"/>
                        <path d="M -9,0 C -9,-2 -11,-6 -11,-10 C -11,-15 -8,-21 -4,-23 C -2,-23 0,-19 0,-19 C 0,-19 2,-23 4,-23 C 8,-21 11,-15 11,-10 C 11,-6 9,-2 9,0 C 5,-1 -5,-1 -9,0 Z" transform="translate(37.4,233.3) rotate(265.0)"
                              :fill="getStatus(17)==='healthy' ? '#ffffff' : statusColors[getStatus(17)]?.crown||'#ffffff'"
                              :stroke="selectedId===17 ? '#2563eb' : (getStatus(17)!=='healthy' ? statusColors[getStatus(17)]?.stroke||'#cbd5e1' : '#cbd5e1')"
                              :stroke-width="selectedId===17 ? '2' : '1'"/>
                        <circle cx="25.7" cy="238.8" r="3"
                                :fill="statusColors[getStatus(17)]?.stroke||'transparent'"
                                stroke="white" stroke-width="0.6"
                                x-show="getStatus(17)!=='healthy'&&getStatus(17)!=='removal'"/>
                        <text x="65.3" y="230.8" text-anchor="middle" dominant-baseline="middle"
                              :fill="selectedId===17?'#2563eb':'#94a3b8'"
                              :font-weight="selectedId===17?'800':'600'"
                              font-size="8" style="pointer-events:none;user-select:none;">17</text>
                    </g>
                    <g @click="selectTooth(18)" style="cursor:pointer;">
                        <line x1="41.8" y1="251.7" x2="53.3" y2="248.3" stroke="#e2e8f0" stroke-width="0.8"/>
                        <path d="M -8,1 C -10,9 -7,17 -5,22 C -3,16 0,13 0,13 C 0,13 3,16 5,22 C 7,17 10,9 8,1 Z" transform="translate(41.8,251.7) rotate(253.7)"
                              :fill="getStatus(18)!=='healthy' ? statusColors[getStatus(18)]?.root||'#f8fafc80' : '#f8fafc80'"
                              :stroke="getStatus(18)!=='healthy' ? statusColors[getStatus(18)]?.rootStroke||'#cbd5e1' : '#cbd5e1'"
                              stroke-width="0.9"/>
                        <path d="M -9,0 C -9,-2 -11,-6 -11,-10 C -11,-15 -8,-21 -4,-23 C -2,-23 0,-19 0,-19 C 0,-19 2,-23 4,-23 C 8,-21 11,-15 11,-10 C 11,-6 9,-2 9,0 C 5,-1 -5,-1 -9,0 Z" transform="translate(41.8,251.7) rotate(253.7)"
                              :fill="getStatus(18)==='healthy' ? '#ffffff' : statusColors[getStatus(18)]?.crown||'#ffffff'"
                              :stroke="selectedId===18 ? '#2563eb' : (getStatus(18)!=='healthy' ? statusColors[getStatus(18)]?.stroke||'#cbd5e1' : '#cbd5e1')"
                              :stroke-width="selectedId===18 ? '2' : '1'"/>
                        <circle cx="31.3" cy="259.4" r="3"
                                :fill="statusColors[getStatus(18)]?.stroke||'transparent'"
                                stroke="white" stroke-width="0.6"
                                x-show="getStatus(18)!=='healthy'&&getStatus(18)!=='removal'"/>
                        <text x="68.6" y="243.8" text-anchor="middle" dominant-baseline="middle"
                              :fill="selectedId===18?'#2563eb':'#94a3b8'"
                              :font-weight="selectedId===18?'800':'600'"
                              font-size="8" style="pointer-events:none;user-select:none;">18</text>
                    </g>
                    <g @click="selectTooth(19)" style="cursor:pointer;">
                        <line x1="50.5" y1="269.1" x2="61.1" y2="263.5" stroke="#e2e8f0" stroke-width="0.8"/>
                        <path d="M -8,1 C -10,9 -7,17 -5,22 C -3,16 0,13 0,13 C 0,13 3,16 5,22 C 7,17 10,9 8,1 Z" transform="translate(50.5,269.1) rotate(242.3)"
                              :fill="getStatus(19)!=='healthy' ? statusColors[getStatus(19)]?.root||'#f8fafc80' : '#f8fafc80'"
                              :stroke="getStatus(19)!=='healthy' ? statusColors[getStatus(19)]?.rootStroke||'#cbd5e1' : '#cbd5e1'"
                              stroke-width="0.9"/>
                        <path d="M -9,0 C -9,-2 -11,-6 -11,-10 C -11,-15 -8,-21 -4,-23 C -2,-23 0,-19 0,-19 C 0,-19 2,-23 4,-23 C 8,-21 11,-15 11,-10 C 11,-6 9,-2 9,0 C 5,-1 -5,-1 -9,0 Z" transform="translate(50.5,269.1) rotate(242.3)"
                              :fill="getStatus(19)==='healthy' ? '#ffffff' : statusColors[getStatus(19)]?.crown||'#ffffff'"
                              :stroke="selectedId===19 ? '#2563eb' : (getStatus(19)!=='healthy' ? statusColors[getStatus(19)]?.stroke||'#cbd5e1' : '#cbd5e1')"
                              :stroke-width="selectedId===19 ? '2' : '1'"/>
                        <circle cx="41.7" cy="278.7" r="3"
                                :fill="statusColors[getStatus(19)]?.stroke||'transparent'"
                                stroke="white" stroke-width="0.6"
                                x-show="getStatus(19)!=='healthy'&&getStatus(19)!=='removal'"/>
                        <text x="75.3" y="256.1" text-anchor="middle" dominant-baseline="middle"
                              :fill="selectedId===19?'#2563eb':'#94a3b8'"
                              :font-weight="selectedId===19?'800':'600'"
                              font-size="8" style="pointer-events:none;user-select:none;">19</text>
                    </g>
                    <g @click="selectTooth(20)" style="cursor:pointer;">
                        <line x1="63.3" y1="284.8" x2="72.6" y2="277.2" stroke="#e2e8f0" stroke-width="0.8"/>
                        <path d="M -5,1 C -7,9 -4,17 -2,22 C -1,16 1,16 2,22 C 4,17 7,9 5,1 Z" transform="translate(63.3,284.8) rotate(231.0)"
                              :fill="getStatus(20)!=='healthy' ? statusColors[getStatus(20)]?.root||'#f8fafc80' : '#f8fafc80'"
                              :stroke="getStatus(20)!=='healthy' ? statusColors[getStatus(20)]?.rootStroke||'#cbd5e1' : '#cbd5e1'"
                              stroke-width="0.9"/>
                        <path d="M -6,0 C -6,-2 -8,-6 -8,-9 C -8,-14 -5,-20 -2,-20 C -1,-20 0,-18 0,-18 C 0,-18 1,-20 2,-20 C 5,-20 8,-14 8,-9 C 8,-6 6,-2 6,0 Z" transform="translate(63.3,284.8) rotate(231.0)"
                              :fill="getStatus(20)==='healthy' ? '#ffffff' : statusColors[getStatus(20)]?.crown||'#ffffff'"
                              :stroke="selectedId===20 ? '#2563eb' : (getStatus(20)!=='healthy' ? statusColors[getStatus(20)]?.stroke||'#cbd5e1' : '#cbd5e1')"
                              :stroke-width="selectedId===20 ? '2' : '1'"/>
                        <circle cx="56.6" cy="295.9" r="3"
                                :fill="statusColors[getStatus(20)]?.stroke||'transparent'"
                                stroke="white" stroke-width="0.6"
                                x-show="getStatus(20)!=='healthy'&&getStatus(20)!=='removal'"/>
                        <text x="85.1" y="267.2" text-anchor="middle" dominant-baseline="middle"
                              :fill="selectedId===20?'#2563eb':'#94a3b8'"
                              :font-weight="selectedId===20?'800':'600'"
                              font-size="8" style="pointer-events:none;user-select:none;">20</text>
                    </g>
                    <g @click="selectTooth(21)" style="cursor:pointer;">
                        <line x1="79.7" y1="298.1" x2="87.3" y2="288.9" stroke="#e2e8f0" stroke-width="0.8"/>
                        <path d="M -5,1 C -7,9 -4,17 -2,22 C -1,16 1,16 2,22 C 4,17 7,9 5,1 Z" transform="translate(79.7,298.1) rotate(219.7)"
                              :fill="getStatus(21)!=='healthy' ? statusColors[getStatus(21)]?.root||'#f8fafc80' : '#f8fafc80'"
                              :stroke="getStatus(21)!=='healthy' ? statusColors[getStatus(21)]?.rootStroke||'#cbd5e1' : '#cbd5e1'"
                              stroke-width="0.9"/>
                        <path d="M -6,0 C -6,-2 -8,-6 -8,-9 C -8,-14 -5,-20 -2,-20 C -1,-20 0,-18 0,-18 C 0,-18 1,-20 2,-20 C 5,-20 8,-14 8,-9 C 8,-6 6,-2 6,0 Z" transform="translate(79.7,298.1) rotate(219.7)"
                              :fill="getStatus(21)==='healthy' ? '#ffffff' : statusColors[getStatus(21)]?.crown||'#ffffff'"
                              :stroke="selectedId===21 ? '#2563eb' : (getStatus(21)!=='healthy' ? statusColors[getStatus(21)]?.stroke||'#cbd5e1' : '#cbd5e1')"
                              :stroke-width="selectedId===21 ? '2' : '1'"/>
                        <circle cx="75.3" cy="310.4" r="3"
                                :fill="statusColors[getStatus(21)]?.stroke||'transparent'"
                                stroke="white" stroke-width="0.6"
                                x-show="getStatus(21)!=='healthy'&&getStatus(21)!=='removal'"/>
                        <text x="97.6" y="276.6" text-anchor="middle" dominant-baseline="middle"
                              :fill="selectedId===21?'#2563eb':'#94a3b8'"
                              :font-weight="selectedId===21?'800':'600'"
                              font-size="8" style="pointer-events:none;user-select:none;">21</text>
                    </g>
                    <g @click="selectTooth(22)" style="cursor:pointer;">
                        <line x1="99.0" y1="308.6" x2="104.7" y2="298.1" stroke="#e2e8f0" stroke-width="0.8"/>
                        <path d="M -4,1 C -5,10 -2,20 0,26 C 2,20 5,10 4,1 Z" transform="translate(99.0,308.6) rotate(208.3)"
                              :fill="getStatus(22)!=='healthy' ? statusColors[getStatus(22)]?.root||'#f8fafc80' : '#f8fafc80'"
                              :stroke="getStatus(22)!=='healthy' ? statusColors[getStatus(22)]?.rootStroke||'#cbd5e1' : '#cbd5e1'"
                              stroke-width="0.9"/>
                        <path d="M -5,0 C -5,-3 -7,-8 -5,-13 C -3,-17 -1,-20 0,-21 C 1,-20 3,-17 5,-13 C 7,-8 5,-3 5,0 Z" transform="translate(99.0,308.6) rotate(208.3)"
                              :fill="getStatus(22)==='healthy' ? '#ffffff' : statusColors[getStatus(22)]?.crown||'#ffffff'"
                              :stroke="selectedId===22 ? '#2563eb' : (getStatus(22)!=='healthy' ? statusColors[getStatus(22)]?.stroke||'#cbd5e1' : '#cbd5e1')"
                              :stroke-width="selectedId===22 ? '2' : '1'"/>
                        <circle cx="97.1" cy="321.5" r="3"
                                :fill="statusColors[getStatus(22)]?.stroke||'transparent'"
                                stroke="white" stroke-width="0.6"
                                x-show="getStatus(22)!=='healthy'&&getStatus(22)!=='removal'"/>
                        <text x="112.3" y="284.0" text-anchor="middle" dominant-baseline="middle"
                              :fill="selectedId===22?'#2563eb':'#94a3b8'"
                              :font-weight="selectedId===22?'800':'600'"
                              font-size="8" style="pointer-events:none;user-select:none;">22</text>
                    </g>
                    <g @click="selectTooth(23)" style="cursor:pointer;">
                        <line x1="120.5" y1="315.8" x2="124.0" y2="304.4" stroke="#e2e8f0" stroke-width="0.8"/>
                        <path d="M -4,1 C -4,10 -2,19 0,24 C 2,19 4,10 4,1 Z" transform="translate(120.5,315.8) rotate(197.0)"
                              :fill="getStatus(23)!=='healthy' ? statusColors[getStatus(23)]?.root||'#f8fafc80' : '#f8fafc80'"
                              :stroke="getStatus(23)!=='healthy' ? statusColors[getStatus(23)]?.rootStroke||'#cbd5e1' : '#cbd5e1'"
                              stroke-width="0.9"/>
                        <path d="M -5,0 C -5,-3 -6,-8 -5,-13 C -3,-16 -1,-18 0,-18 C 1,-18 3,-16 5,-13 C 6,-8 5,-3 5,0 Z" transform="translate(120.5,315.8) rotate(197.0)"
                              :fill="getStatus(23)==='healthy' ? '#ffffff' : statusColors[getStatus(23)]?.crown||'#ffffff'"
                              :stroke="selectedId===23 ? '#2563eb' : (getStatus(23)!=='healthy' ? statusColors[getStatus(23)]?.stroke||'#cbd5e1' : '#cbd5e1')"
                              :stroke-width="selectedId===23 ? '2' : '1'"/>
                        <circle cx="121.2" cy="328.8" r="3"
                                :fill="statusColors[getStatus(23)]?.stroke||'transparent'"
                                stroke="white" stroke-width="0.6"
                                x-show="getStatus(23)!=='healthy'&&getStatus(23)!=='removal'"/>
                        <text x="128.7" y="289.1" text-anchor="middle" dominant-baseline="middle"
                              :fill="selectedId===23?'#2563eb':'#94a3b8'"
                              :font-weight="selectedId===23?'800':'600'"
                              font-size="8" style="pointer-events:none;user-select:none;">23</text>
                    </g>
                    <g @click="selectTooth(24)" style="cursor:pointer;">
                        <line x1="143.3" y1="319.5" x2="144.5" y2="307.6" stroke="#e2e8f0" stroke-width="0.8"/>
                        <path d="M -4,1 C -4,10 -2,19 0,24 C 2,19 4,10 4,1 Z" transform="translate(143.3,319.5) rotate(185.7)"
                              :fill="getStatus(24)!=='healthy' ? statusColors[getStatus(24)]?.root||'#f8fafc80' : '#f8fafc80'"
                              :stroke="getStatus(24)!=='healthy' ? statusColors[getStatus(24)]?.rootStroke||'#cbd5e1' : '#cbd5e1'"
                              stroke-width="0.9"/>
                        <path d="M -5,0 C -5,-3 -6,-8 -5,-13 C -3,-16 -1,-18 0,-18 C 1,-18 3,-16 5,-13 C 6,-8 5,-3 5,0 Z" transform="translate(143.3,319.5) rotate(185.7)"
                              :fill="getStatus(24)==='healthy' ? '#ffffff' : statusColors[getStatus(24)]?.crown||'#ffffff'"
                              :stroke="selectedId===24 ? '#2563eb' : (getStatus(24)!=='healthy' ? statusColors[getStatus(24)]?.stroke||'#cbd5e1' : '#cbd5e1')"
                              :stroke-width="selectedId===24 ? '2' : '1'"/>
                        <circle cx="146.6" cy="332.1" r="3"
                                :fill="statusColors[getStatus(24)]?.stroke||'transparent'"
                                stroke="white" stroke-width="0.6"
                                x-show="getStatus(24)!=='healthy'&&getStatus(24)!=='removal'"/>
                        <text x="146.1" y="291.7" text-anchor="middle" dominant-baseline="middle"
                              :fill="selectedId===24?'#2563eb':'#94a3b8'"
                              :font-weight="selectedId===24?'800':'600'"
                              font-size="8" style="pointer-events:none;user-select:none;">24</text>
                    </g>
                    <g @click="selectTooth(25)" style="cursor:pointer;">
                        <line x1="166.7" y1="319.5" x2="165.5" y2="307.6" stroke="#e2e8f0" stroke-width="0.8"/>
                        <path d="M -4,1 C -4,10 -2,19 0,24 C 2,19 4,10 4,1 Z" transform="translate(166.7,319.5) rotate(174.3)"
                              :fill="getStatus(25)!=='healthy' ? statusColors[getStatus(25)]?.root||'#f8fafc80' : '#f8fafc80'"
                              :stroke="getStatus(25)!=='healthy' ? statusColors[getStatus(25)]?.rootStroke||'#cbd5e1' : '#cbd5e1'"
                              stroke-width="0.9"/>
                        <path d="M -5,0 C -5,-3 -6,-8 -5,-13 C -3,-16 -1,-18 0,-18 C 1,-18 3,-16 5,-13 C 6,-8 5,-3 5,0 Z" transform="translate(166.7,319.5) rotate(174.3)"
                              :fill="getStatus(25)==='healthy' ? '#ffffff' : statusColors[getStatus(25)]?.crown||'#ffffff'"
                              :stroke="selectedId===25 ? '#2563eb' : (getStatus(25)!=='healthy' ? statusColors[getStatus(25)]?.stroke||'#cbd5e1' : '#cbd5e1')"
                              :stroke-width="selectedId===25 ? '2' : '1'"/>
                        <circle cx="172.3" cy="331.2" r="3"
                                :fill="statusColors[getStatus(25)]?.stroke||'transparent'"
                                stroke="white" stroke-width="0.6"
                                x-show="getStatus(25)!=='healthy'&&getStatus(25)!=='removal'"/>
                        <text x="163.9" y="291.7" text-anchor="middle" dominant-baseline="middle"
                              :fill="selectedId===25?'#2563eb':'#94a3b8'"
                              :font-weight="selectedId===25?'800':'600'"
                              font-size="8" style="pointer-events:none;user-select:none;">25</text>
                    </g>
                    <g @click="selectTooth(26)" style="cursor:pointer;">
                        <line x1="189.5" y1="315.8" x2="186.0" y2="304.4" stroke="#e2e8f0" stroke-width="0.8"/>
                        <path d="M -4,1 C -4,10 -2,19 0,24 C 2,19 4,10 4,1 Z" transform="translate(189.5,315.8) rotate(163.0)"
                              :fill="getStatus(26)!=='healthy' ? statusColors[getStatus(26)]?.root||'#f8fafc80' : '#f8fafc80'"
                              :stroke="getStatus(26)!=='healthy' ? statusColors[getStatus(26)]?.rootStroke||'#cbd5e1' : '#cbd5e1'"
                              stroke-width="0.9"/>
                        <path d="M -5,0 C -5,-3 -6,-8 -5,-13 C -3,-16 -1,-18 0,-18 C 1,-18 3,-16 5,-13 C 6,-8 5,-3 5,0 Z" transform="translate(189.5,315.8) rotate(163.0)"
                              :fill="getStatus(26)==='healthy' ? '#ffffff' : statusColors[getStatus(26)]?.crown||'#ffffff'"
                              :stroke="selectedId===26 ? '#2563eb' : (getStatus(26)!=='healthy' ? statusColors[getStatus(26)]?.stroke||'#cbd5e1' : '#cbd5e1')"
                              :stroke-width="selectedId===26 ? '2' : '1'"/>
                        <circle cx="197.3" cy="326.2" r="3"
                                :fill="statusColors[getStatus(26)]?.stroke||'transparent'"
                                stroke="white" stroke-width="0.6"
                                x-show="getStatus(26)!=='healthy'&&getStatus(26)!=='removal'"/>
                        <text x="181.3" y="289.1" text-anchor="middle" dominant-baseline="middle"
                              :fill="selectedId===26?'#2563eb':'#94a3b8'"
                              :font-weight="selectedId===26?'800':'600'"
                              font-size="8" style="pointer-events:none;user-select:none;">26</text>
                    </g>
                    <g @click="selectTooth(27)" style="cursor:pointer;">
                        <line x1="211.0" y1="308.6" x2="205.3" y2="298.1" stroke="#e2e8f0" stroke-width="0.8"/>
                        <path d="M -4,1 C -5,10 -2,20 0,26 C 2,20 5,10 4,1 Z" transform="translate(211.0,308.6) rotate(151.7)"
                              :fill="getStatus(27)!=='healthy' ? statusColors[getStatus(27)]?.root||'#f8fafc80' : '#f8fafc80'"
                              :stroke="getStatus(27)!=='healthy' ? statusColors[getStatus(27)]?.rootStroke||'#cbd5e1' : '#cbd5e1'"
                              stroke-width="0.9"/>
                        <path d="M -5,0 C -5,-3 -7,-8 -5,-13 C -3,-17 -1,-20 0,-21 C 1,-20 3,-17 5,-13 C 7,-8 5,-3 5,0 Z" transform="translate(211.0,308.6) rotate(151.7)"
                              :fill="getStatus(27)==='healthy' ? '#ffffff' : statusColors[getStatus(27)]?.crown||'#ffffff'"
                              :stroke="selectedId===27 ? '#2563eb' : (getStatus(27)!=='healthy' ? statusColors[getStatus(27)]?.stroke||'#cbd5e1' : '#cbd5e1')"
                              :stroke-width="selectedId===27 ? '2' : '1'"/>
                        <circle cx="220.7" cy="317.3" r="3"
                                :fill="statusColors[getStatus(27)]?.stroke||'transparent'"
                                stroke="white" stroke-width="0.6"
                                x-show="getStatus(27)!=='healthy'&&getStatus(27)!=='removal'"/>
                        <text x="197.7" y="284.0" text-anchor="middle" dominant-baseline="middle"
                              :fill="selectedId===27?'#2563eb':'#94a3b8'"
                              :font-weight="selectedId===27?'800':'600'"
                              font-size="8" style="pointer-events:none;user-select:none;">27</text>
                    </g>
                    <g @click="selectTooth(28)" style="cursor:pointer;">
                        <line x1="230.3" y1="298.1" x2="222.7" y2="288.9" stroke="#e2e8f0" stroke-width="0.8"/>
                        <path d="M -5,1 C -7,9 -4,17 -2,22 C -1,16 1,16 2,22 C 4,17 7,9 5,1 Z" transform="translate(230.3,298.1) rotate(140.3)"
                              :fill="getStatus(28)!=='healthy' ? statusColors[getStatus(28)]?.root||'#f8fafc80' : '#f8fafc80'"
                              :stroke="getStatus(28)!=='healthy' ? statusColors[getStatus(28)]?.rootStroke||'#cbd5e1' : '#cbd5e1'"
                              stroke-width="0.9"/>
                        <path d="M -6,0 C -6,-2 -8,-6 -8,-9 C -8,-14 -5,-20 -2,-20 C -1,-20 0,-18 0,-18 C 0,-18 1,-20 2,-20 C 5,-20 8,-14 8,-9 C 8,-6 6,-2 6,0 Z" transform="translate(230.3,298.1) rotate(140.3)"
                              :fill="getStatus(28)==='healthy' ? '#ffffff' : statusColors[getStatus(28)]?.crown||'#ffffff'"
                              :stroke="selectedId===28 ? '#2563eb' : (getStatus(28)!=='healthy' ? statusColors[getStatus(28)]?.stroke||'#cbd5e1' : '#cbd5e1')"
                              :stroke-width="selectedId===28 ? '2' : '1'"/>
                        <circle cx="241.5" cy="304.7" r="3"
                                :fill="statusColors[getStatus(28)]?.stroke||'transparent'"
                                stroke="white" stroke-width="0.6"
                                x-show="getStatus(28)!=='healthy'&&getStatus(28)!=='removal'"/>
                        <text x="212.4" y="276.6" text-anchor="middle" dominant-baseline="middle"
                              :fill="selectedId===28?'#2563eb':'#94a3b8'"
                              :font-weight="selectedId===28?'800':'600'"
                              font-size="8" style="pointer-events:none;user-select:none;">28</text>
                    </g>
                    <g @click="selectTooth(29)" style="cursor:pointer;">
                        <line x1="246.7" y1="284.8" x2="237.4" y2="277.2" stroke="#e2e8f0" stroke-width="0.8"/>
                        <path d="M -5,1 C -7,9 -4,17 -2,22 C -1,16 1,16 2,22 C 4,17 7,9 5,1 Z" transform="translate(246.7,284.8) rotate(129.0)"
                              :fill="getStatus(29)!=='healthy' ? statusColors[getStatus(29)]?.root||'#f8fafc80' : '#f8fafc80'"
                              :stroke="getStatus(29)!=='healthy' ? statusColors[getStatus(29)]?.rootStroke||'#cbd5e1' : '#cbd5e1'"
                              stroke-width="0.9"/>
                        <path d="M -6,0 C -6,-2 -8,-6 -8,-9 C -8,-14 -5,-20 -2,-20 C -1,-20 0,-18 0,-18 C 0,-18 1,-20 2,-20 C 5,-20 8,-14 8,-9 C 8,-6 6,-2 6,0 Z" transform="translate(246.7,284.8) rotate(129.0)"
                              :fill="getStatus(29)==='healthy' ? '#ffffff' : statusColors[getStatus(29)]?.crown||'#ffffff'"
                              :stroke="selectedId===29 ? '#2563eb' : (getStatus(29)!=='healthy' ? statusColors[getStatus(29)]?.stroke||'#cbd5e1' : '#cbd5e1')"
                              :stroke-width="selectedId===29 ? '2' : '1'"/>
                        <circle cx="259.0" cy="289.0" r="3"
                                :fill="statusColors[getStatus(29)]?.stroke||'transparent'"
                                stroke="white" stroke-width="0.6"
                                x-show="getStatus(29)!=='healthy'&&getStatus(29)!=='removal'"/>
                        <text x="224.9" y="267.2" text-anchor="middle" dominant-baseline="middle"
                              :fill="selectedId===29?'#2563eb':'#94a3b8'"
                              :font-weight="selectedId===29?'800':'600'"
                              font-size="8" style="pointer-events:none;user-select:none;">29</text>
                    </g>
                    <g @click="selectTooth(30)" style="cursor:pointer;">
                        <line x1="259.5" y1="269.1" x2="248.9" y2="263.5" stroke="#e2e8f0" stroke-width="0.8"/>
                        <path d="M -8,1 C -10,9 -7,17 -5,22 C -3,16 0,13 0,13 C 0,13 3,16 5,22 C 7,17 10,9 8,1 Z" transform="translate(259.5,269.1) rotate(117.7)"
                              :fill="getStatus(30)!=='healthy' ? statusColors[getStatus(30)]?.root||'#f8fafc80' : '#f8fafc80'"
                              :stroke="getStatus(30)!=='healthy' ? statusColors[getStatus(30)]?.rootStroke||'#cbd5e1' : '#cbd5e1'"
                              stroke-width="0.9"/>
                        <path d="M -9,0 C -9,-2 -11,-6 -11,-10 C -11,-15 -8,-21 -4,-23 C -2,-23 0,-19 0,-19 C 0,-19 2,-23 4,-23 C 8,-21 11,-15 11,-10 C 11,-6 9,-2 9,0 C 5,-1 -5,-1 -9,0 Z" transform="translate(259.5,269.1) rotate(117.7)"
                              :fill="getStatus(30)==='healthy' ? '#ffffff' : statusColors[getStatus(30)]?.crown||'#ffffff'"
                              :stroke="selectedId===30 ? '#2563eb' : (getStatus(30)!=='healthy' ? statusColors[getStatus(30)]?.stroke||'#cbd5e1' : '#cbd5e1')"
                              :stroke-width="selectedId===30 ? '2' : '1'"/>
                        <circle cx="272.4" cy="270.8" r="3"
                                :fill="statusColors[getStatus(30)]?.stroke||'transparent'"
                                stroke="white" stroke-width="0.6"
                                x-show="getStatus(30)!=='healthy'&&getStatus(30)!=='removal'"/>
                        <text x="234.7" y="256.1" text-anchor="middle" dominant-baseline="middle"
                              :fill="selectedId===30?'#2563eb':'#94a3b8'"
                              :font-weight="selectedId===30?'800':'600'"
                              font-size="8" style="pointer-events:none;user-select:none;">30</text>
                    </g>
                    <g @click="selectTooth(31)" style="cursor:pointer;">
                        <line x1="268.2" y1="251.7" x2="256.7" y2="248.3" stroke="#e2e8f0" stroke-width="0.8"/>
                        <path d="M -8,1 C -10,9 -7,17 -5,22 C -3,16 0,13 0,13 C 0,13 3,16 5,22 C 7,17 10,9 8,1 Z" transform="translate(268.2,251.7) rotate(106.3)"
                              :fill="getStatus(31)!=='healthy' ? statusColors[getStatus(31)]?.root||'#f8fafc80' : '#f8fafc80'"
                              :stroke="getStatus(31)!=='healthy' ? statusColors[getStatus(31)]?.rootStroke||'#cbd5e1' : '#cbd5e1'"
                              stroke-width="0.9"/>
                        <path d="M -9,0 C -9,-2 -11,-6 -11,-10 C -11,-15 -8,-21 -4,-23 C -2,-23 0,-19 0,-19 C 0,-19 2,-23 4,-23 C 8,-21 11,-15 11,-10 C 11,-6 9,-2 9,0 C 5,-1 -5,-1 -9,0 Z" transform="translate(268.2,251.7) rotate(106.3)"
                              :fill="getStatus(31)==='healthy' ? '#ffffff' : statusColors[getStatus(31)]?.crown||'#ffffff'"
                              :stroke="selectedId===31 ? '#2563eb' : (getStatus(31)!=='healthy' ? statusColors[getStatus(31)]?.stroke||'#cbd5e1' : '#cbd5e1')"
                              :stroke-width="selectedId===31 ? '2' : '1'"/>
                        <circle cx="281.2" cy="250.9" r="3"
                                :fill="statusColors[getStatus(31)]?.stroke||'transparent'"
                                stroke="white" stroke-width="0.6"
                                x-show="getStatus(31)!=='healthy'&&getStatus(31)!=='removal'"/>
                        <text x="241.4" y="243.8" text-anchor="middle" dominant-baseline="middle"
                              :fill="selectedId===31?'#2563eb':'#94a3b8'"
                              :font-weight="selectedId===31?'800':'600'"
                              font-size="8" style="pointer-events:none;user-select:none;">31</text>
                    </g>
                    <g @click="selectTooth(32)" style="cursor:pointer;">
                        <line x1="272.6" y1="233.3" x2="260.6" y2="232.2" stroke="#e2e8f0" stroke-width="0.8"/>
                        <path d="M -8,1 C -10,9 -7,17 -5,22 C -3,16 0,13 0,13 C 0,13 3,16 5,22 C 7,17 10,9 8,1 Z" transform="translate(272.6,233.3) rotate(95.0)"
                              :fill="getStatus(32)!=='healthy' ? statusColors[getStatus(32)]?.root||'#f8fafc80' : '#f8fafc80'"
                              :stroke="getStatus(32)!=='healthy' ? statusColors[getStatus(32)]?.rootStroke||'#cbd5e1' : '#cbd5e1'"
                              stroke-width="0.9"/>
                        <path d="M -9,0 C -9,-2 -11,-6 -11,-10 C -11,-15 -8,-21 -4,-23 C -2,-23 0,-19 0,-19 C 0,-19 2,-23 4,-23 C 8,-21 11,-15 11,-10 C 11,-6 9,-2 9,0 C 5,-1 -5,-1 -9,0 Z" transform="translate(272.6,233.3) rotate(95.0)"
                              :fill="getStatus(32)==='healthy' ? '#ffffff' : statusColors[getStatus(32)]?.crown||'#ffffff'"
                              :stroke="selectedId===32 ? '#2563eb' : (getStatus(32)!=='healthy' ? statusColors[getStatus(32)]?.stroke||'#cbd5e1' : '#cbd5e1')"
                              :stroke-width="selectedId===32 ? '2' : '1'"/>
                        <circle cx="285.1" cy="229.9" r="3"
                                :fill="statusColors[getStatus(32)]?.stroke||'transparent'"
                                stroke="white" stroke-width="0.6"
                                x-show="getStatus(32)!=='healthy'&&getStatus(32)!=='removal'"/>
                        <text x="244.7" y="230.8" text-anchor="middle" dominant-baseline="middle"
                              :fill="selectedId===32?'#2563eb':'#94a3b8'"
                              :font-weight="selectedId===32?'800':'600'"
                              font-size="8" style="pointer-events:none;user-select:none;">32</text>
                    </g>

                </svg>
            </div>
                </div>

                <!-- Right: Linear Dental Chart -->
                <div style="flex:1.5;min-width:420px;display:flex;flex-direction:column;gap:14px;justify-content:center;overflow:hidden;">
                    {{-- === MAXILLA === --}}
            <div style="margin-bottom:14px;">
                <div style="display:flex;justify-content:space-between;font-size:11px;font-weight:700;color:#5C95D1;margin-bottom:5px;padding:0 4px;">
                    <span>الجهة اليمنى للمريض</span>
                    <span style="color:#1D63B8;">الفك العلوي — MAXILLA</span>
                    <span>الجهة اليسرى للمريض</span>
                </div>
                <div class="jaw-scroll-container" style="background:#E6F0FA;border:1px solid #D2E4F5;border-radius:10px;">
                    <div @click="selectTooth(1)"
                         :class="selectedId===1?'tooth-selected':''"
                         :style="selectedId===1?'border:2px solid #2563eb;background:#eff6ff;border-radius:10px;':'border:1px solid #B4D3F2;background:#fff;border-radius:10px;'+(getStatus(1)==='removal'?'opacity:0.45;':'')"
                         style="flex:1;min-width:44px;max-width:52px;display:flex;flex-direction:column;align-items:center;padding:5px 2px;cursor:pointer;transition:all .2s;">
                        <span style="font-size:10px;font-weight:700;color:#345E9C;margin-bottom:2px;">1</span>
                        <svg viewBox="-2 -2 44 89" style="width:34px;height:76px;display:block;overflow:visible;" x-show="getStatus(1)!=='removal'">
                            <g x-show="getStatus(1)==='implantation'">
                                <line x1="10" y1="44" x2="30" y2="44" stroke="#8b5cf6" stroke-width="2" opacity="0.3"/>
                                <path d="M 16,42 L 16,18 C 16,14 18,12 20,12 C 22,12 24,14 24,18 L 24,42 Z" fill="#8b5cf610" stroke="#8b5cf6" stroke-width="1.5"/>
                                <line x1="14" y1="22" x2="26" y2="22" stroke="#8b5cf6" stroke-width="1.5"/>
                                <line x1="15" y1="28" x2="25" y2="28" stroke="#8b5cf6" stroke-width="1.5"/>
                                <line x1="15" y1="34" x2="25" y2="34" stroke="#8b5cf6" stroke-width="1.5"/>
                            </g>
                            <path d="M 12,45 C 10,32 6,24 8,15 C 9,10 14,12 16,28 C 17,14 21,10 23,12 C 25,14 29,26 28,45 C 24,47 16,47 12,45 Z" x-show="getStatus(1)!=='implantation'" :fill="getColor(1).root" :stroke="getColor(1).rootStroke" stroke-width="1"/>
                            <path d="M 11,44 C 11,46 9,50 9,54 C 9,58 11,66 14,68 C 16,69 18,65 20,65 C 22,65 24,69 26,68 C 29,66 31,58 31,54 C 31,50 29,46 29,44 C 25,46 15,46 11,44 Z" :fill="getColor(1).crown" :stroke="getColor(1).stroke" :stroke-width="selectedId===1?'2':'1.2'"/>
                            <path d="M 15,48 C 15,58 25,58 25,48" fill="none" stroke="#e2e8f0" stroke-width="0.8" x-show="getStatus(1)!=='implantation'"/>
                            <path d="M 17,54 C 15,57 15,62 17,64 C 19,65 21,65 23,63 C 25,60 21,54 17,54 Z" fill="#f43f5e40" stroke="#f43f5e" stroke-width="1" x-show="getStatus(1)==='caries'"/>
                            <path d="M 12,48 L 16,56 L 24,56 L 28,48 Z" fill="#10b98135" stroke="#10b981" stroke-width="1" x-show="getStatus(1)==='surgery'"/>
                            <path d="M 11,45 C 16,47 24,47 29,45" fill="none" stroke="#f97316" stroke-width="3" stroke-linecap="round" x-show="getStatus(1)==='gingivitis'"/>
                            <path d="M 6,32 C 10,22 30,22 34,32 C 30,36 10,36 6,32 Z" fill="#3b82f610" stroke="#3b82f6" stroke-width="1.5" stroke-dasharray="1,1" x-show="getStatus(1)==='periodontitis'"/>
                            <circle cx="20" cy="12" r="6" fill="#64748b15" stroke="#64748b" stroke-width="1" x-show="getStatus(1)==='periostitis'"/>
                            <circle cx="20" cy="54" r="3.5" fill="#8b5cf6" stroke="white" stroke-width="0.8" x-show="getStatus(1)==='implantation'"/>
                            <circle cx="20" cy="80" r="2.5" fill="#2563eb" x-show="selectedId===1"/>
                        </svg>
                        <svg viewBox="-2 -2 44 89" style="width:34px;height:76px;display:block;" x-show="getStatus(1)==='removal'">
                            <path d="M 12,45 C 10,32 6,24 8,15 C 9,10 14,12 16,28 C 17,14 21,10 23,12 C 25,14 29,26 28,45 C 24,47 16,47 12,45 Z" fill="none" stroke="#cbd5e1" stroke-width="1" stroke-dasharray="2,2"/>
                            <path d="M 11,44 C 11,46 9,50 9,54 C 9,58 11,66 14,68 C 16,69 18,65 20,65 C 22,65 24,69 26,68 C 29,66 31,58 31,54 C 31,50 29,46 29,44 C 25,46 15,46 11,44 Z" fill="none" stroke="#cbd5e1" stroke-width="1" stroke-dasharray="2,2"/>
                            <line x1="14" y1="48" x2="26" y2="62" stroke="#ef4444" stroke-width="2" stroke-linecap="round"/>
                            <line x1="26" y1="48" x2="14" y2="62" stroke="#ef4444" stroke-width="2" stroke-linecap="round"/>
                        </svg>
                    </div>
                    <div @click="selectTooth(2)"
                         :class="selectedId===2?'tooth-selected':''"
                         :style="selectedId===2?'border:2px solid #2563eb;background:#eff6ff;border-radius:10px;':'border:1px solid #B4D3F2;background:#fff;border-radius:10px;'+(getStatus(2)==='removal'?'opacity:0.45;':'')"
                         style="flex:1;min-width:44px;max-width:52px;display:flex;flex-direction:column;align-items:center;padding:5px 2px;cursor:pointer;transition:all .2s;">
                        <span style="font-size:10px;font-weight:700;color:#345E9C;margin-bottom:2px;">2</span>
                        <svg viewBox="-2 -2 44 89" style="width:34px;height:76px;display:block;overflow:visible;" x-show="getStatus(2)!=='removal'">
                            <g x-show="getStatus(2)==='implantation'">
                                <line x1="10" y1="44" x2="30" y2="44" stroke="#8b5cf6" stroke-width="2" opacity="0.3"/>
                                <path d="M 16,42 L 16,18 C 16,14 18,12 20,12 C 22,12 24,14 24,18 L 24,42 Z" fill="#8b5cf610" stroke="#8b5cf6" stroke-width="1.5"/>
                                <line x1="14" y1="22" x2="26" y2="22" stroke="#8b5cf6" stroke-width="1.5"/>
                                <line x1="15" y1="28" x2="25" y2="28" stroke="#8b5cf6" stroke-width="1.5"/>
                                <line x1="15" y1="34" x2="25" y2="34" stroke="#8b5cf6" stroke-width="1.5"/>
                            </g>
                            <path d="M 12,45 C 10,32 6,24 8,15 C 9,10 14,12 16,28 C 17,14 21,10 23,12 C 25,14 29,26 28,45 C 24,47 16,47 12,45 Z" x-show="getStatus(2)!=='implantation'" :fill="getColor(2).root" :stroke="getColor(2).rootStroke" stroke-width="1"/>
                            <path d="M 11,44 C 11,46 9,50 9,54 C 9,58 11,66 14,68 C 16,69 18,65 20,65 C 22,65 24,69 26,68 C 29,66 31,58 31,54 C 31,50 29,46 29,44 C 25,46 15,46 11,44 Z" :fill="getColor(2).crown" :stroke="getColor(2).stroke" :stroke-width="selectedId===2?'2':'1.2'"/>
                            <path d="M 15,48 C 15,58 25,58 25,48" fill="none" stroke="#e2e8f0" stroke-width="0.8" x-show="getStatus(2)!=='implantation'"/>
                            <path d="M 17,54 C 15,57 15,62 17,64 C 19,65 21,65 23,63 C 25,60 21,54 17,54 Z" fill="#f43f5e40" stroke="#f43f5e" stroke-width="1" x-show="getStatus(2)==='caries'"/>
                            <path d="M 12,48 L 16,56 L 24,56 L 28,48 Z" fill="#10b98135" stroke="#10b981" stroke-width="1" x-show="getStatus(2)==='surgery'"/>
                            <path d="M 11,45 C 16,47 24,47 29,45" fill="none" stroke="#f97316" stroke-width="3" stroke-linecap="round" x-show="getStatus(2)==='gingivitis'"/>
                            <path d="M 6,32 C 10,22 30,22 34,32 C 30,36 10,36 6,32 Z" fill="#3b82f610" stroke="#3b82f6" stroke-width="1.5" stroke-dasharray="1,1" x-show="getStatus(2)==='periodontitis'"/>
                            <circle cx="20" cy="12" r="6" fill="#64748b15" stroke="#64748b" stroke-width="1" x-show="getStatus(2)==='periostitis'"/>
                            <circle cx="20" cy="54" r="3.5" fill="#8b5cf6" stroke="white" stroke-width="0.8" x-show="getStatus(2)==='implantation'"/>
                            <circle cx="20" cy="80" r="2.5" fill="#2563eb" x-show="selectedId===2"/>
                        </svg>
                        <svg viewBox="-2 -2 44 89" style="width:34px;height:76px;display:block;" x-show="getStatus(2)==='removal'">
                            <path d="M 12,45 C 10,32 6,24 8,15 C 9,10 14,12 16,28 C 17,14 21,10 23,12 C 25,14 29,26 28,45 C 24,47 16,47 12,45 Z" fill="none" stroke="#cbd5e1" stroke-width="1" stroke-dasharray="2,2"/>
                            <path d="M 11,44 C 11,46 9,50 9,54 C 9,58 11,66 14,68 C 16,69 18,65 20,65 C 22,65 24,69 26,68 C 29,66 31,58 31,54 C 31,50 29,46 29,44 C 25,46 15,46 11,44 Z" fill="none" stroke="#cbd5e1" stroke-width="1" stroke-dasharray="2,2"/>
                            <line x1="14" y1="48" x2="26" y2="62" stroke="#ef4444" stroke-width="2" stroke-linecap="round"/>
                            <line x1="26" y1="48" x2="14" y2="62" stroke="#ef4444" stroke-width="2" stroke-linecap="round"/>
                        </svg>
                    </div>
                    <div @click="selectTooth(3)"
                         :class="selectedId===3?'tooth-selected':''"
                         :style="selectedId===3?'border:2px solid #2563eb;background:#eff6ff;border-radius:10px;':'border:1px solid #B4D3F2;background:#fff;border-radius:10px;'+(getStatus(3)==='removal'?'opacity:0.45;':'')"
                         style="flex:1;min-width:44px;max-width:52px;display:flex;flex-direction:column;align-items:center;padding:5px 2px;cursor:pointer;transition:all .2s;">
                        <span style="font-size:10px;font-weight:700;color:#345E9C;margin-bottom:2px;">3</span>
                        <svg viewBox="-2 -2 44 89" style="width:34px;height:76px;display:block;overflow:visible;" x-show="getStatus(3)!=='removal'">
                            <g x-show="getStatus(3)==='implantation'">
                                <line x1="10" y1="44" x2="30" y2="44" stroke="#8b5cf6" stroke-width="2" opacity="0.3"/>
                                <path d="M 16,42 L 16,18 C 16,14 18,12 20,12 C 22,12 24,14 24,18 L 24,42 Z" fill="#8b5cf610" stroke="#8b5cf6" stroke-width="1.5"/>
                                <line x1="14" y1="22" x2="26" y2="22" stroke="#8b5cf6" stroke-width="1.5"/>
                                <line x1="15" y1="28" x2="25" y2="28" stroke="#8b5cf6" stroke-width="1.5"/>
                                <line x1="15" y1="34" x2="25" y2="34" stroke="#8b5cf6" stroke-width="1.5"/>
                            </g>
                            <path d="M 12,45 C 10,32 6,24 8,15 C 9,10 14,12 16,28 C 17,14 21,10 23,12 C 25,14 29,26 28,45 C 24,47 16,47 12,45 Z" x-show="getStatus(3)!=='implantation'" :fill="getColor(3).root" :stroke="getColor(3).rootStroke" stroke-width="1"/>
                            <path d="M 11,44 C 11,46 9,50 9,54 C 9,58 11,66 14,68 C 16,69 18,65 20,65 C 22,65 24,69 26,68 C 29,66 31,58 31,54 C 31,50 29,46 29,44 C 25,46 15,46 11,44 Z" :fill="getColor(3).crown" :stroke="getColor(3).stroke" :stroke-width="selectedId===3?'2':'1.2'"/>
                            <path d="M 15,48 C 15,58 25,58 25,48" fill="none" stroke="#e2e8f0" stroke-width="0.8" x-show="getStatus(3)!=='implantation'"/>
                            <path d="M 17,54 C 15,57 15,62 17,64 C 19,65 21,65 23,63 C 25,60 21,54 17,54 Z" fill="#f43f5e40" stroke="#f43f5e" stroke-width="1" x-show="getStatus(3)==='caries'"/>
                            <path d="M 12,48 L 16,56 L 24,56 L 28,48 Z" fill="#10b98135" stroke="#10b981" stroke-width="1" x-show="getStatus(3)==='surgery'"/>
                            <path d="M 11,45 C 16,47 24,47 29,45" fill="none" stroke="#f97316" stroke-width="3" stroke-linecap="round" x-show="getStatus(3)==='gingivitis'"/>
                            <path d="M 6,32 C 10,22 30,22 34,32 C 30,36 10,36 6,32 Z" fill="#3b82f610" stroke="#3b82f6" stroke-width="1.5" stroke-dasharray="1,1" x-show="getStatus(3)==='periodontitis'"/>
                            <circle cx="20" cy="12" r="6" fill="#64748b15" stroke="#64748b" stroke-width="1" x-show="getStatus(3)==='periostitis'"/>
                            <circle cx="20" cy="54" r="3.5" fill="#8b5cf6" stroke="white" stroke-width="0.8" x-show="getStatus(3)==='implantation'"/>
                            <circle cx="20" cy="80" r="2.5" fill="#2563eb" x-show="selectedId===3"/>
                        </svg>
                        <svg viewBox="-2 -2 44 89" style="width:34px;height:76px;display:block;" x-show="getStatus(3)==='removal'">
                            <path d="M 12,45 C 10,32 6,24 8,15 C 9,10 14,12 16,28 C 17,14 21,10 23,12 C 25,14 29,26 28,45 C 24,47 16,47 12,45 Z" fill="none" stroke="#cbd5e1" stroke-width="1" stroke-dasharray="2,2"/>
                            <path d="M 11,44 C 11,46 9,50 9,54 C 9,58 11,66 14,68 C 16,69 18,65 20,65 C 22,65 24,69 26,68 C 29,66 31,58 31,54 C 31,50 29,46 29,44 C 25,46 15,46 11,44 Z" fill="none" stroke="#cbd5e1" stroke-width="1" stroke-dasharray="2,2"/>
                            <line x1="14" y1="48" x2="26" y2="62" stroke="#ef4444" stroke-width="2" stroke-linecap="round"/>
                            <line x1="26" y1="48" x2="14" y2="62" stroke="#ef4444" stroke-width="2" stroke-linecap="round"/>
                        </svg>
                    </div>
                    <div @click="selectTooth(4)"
                         :class="selectedId===4?'tooth-selected':''"
                         :style="selectedId===4?'border:2px solid #2563eb;background:#eff6ff;border-radius:10px;':'border:1px solid #B4D3F2;background:#fff;border-radius:10px;'+(getStatus(4)==='removal'?'opacity:0.45;':'')"
                         style="flex:1;min-width:44px;max-width:52px;display:flex;flex-direction:column;align-items:center;padding:5px 2px;cursor:pointer;transition:all .2s;">
                        <span style="font-size:10px;font-weight:700;color:#345E9C;margin-bottom:2px;">4</span>
                        <svg viewBox="-2 -2 44 89" style="width:34px;height:76px;display:block;overflow:visible;" x-show="getStatus(4)!=='removal'">
                            <g x-show="getStatus(4)==='implantation'">
                                <line x1="10" y1="44" x2="30" y2="44" stroke="#8b5cf6" stroke-width="2" opacity="0.3"/>
                                <path d="M 16,42 L 16,18 C 16,14 18,12 20,12 C 22,12 24,14 24,18 L 24,42 Z" fill="#8b5cf610" stroke="#8b5cf6" stroke-width="1.5"/>
                                <line x1="14" y1="22" x2="26" y2="22" stroke="#8b5cf6" stroke-width="1.5"/>
                                <line x1="15" y1="28" x2="25" y2="28" stroke="#8b5cf6" stroke-width="1.5"/>
                                <line x1="15" y1="34" x2="25" y2="34" stroke="#8b5cf6" stroke-width="1.5"/>
                            </g>
                            <path d="M 13,45 C 11,30 14,18 16,14 C 18,14 21,25 21,30 C 22,22 25,18 26,18 C 27,18 29,32 27,45 Z" x-show="getStatus(4)!=='implantation'" :fill="getColor(4).root" :stroke="getColor(4).rootStroke" stroke-width="1"/>
                            <path d="M 12,44 C 12,46 11,50 11,53 C 11,57 14,65 17,66 C 18,66 19,64 20,64 C 21,64 22,66 23,66 C 26,65 29,57 29,53 C 29,50 28,46 28,44 Z" :fill="getColor(4).crown" :stroke="getColor(4).stroke" :stroke-width="selectedId===4?'2':'1.2'"/>
                            <path d="M 15,48 C 15,58 25,58 25,48" fill="none" stroke="#e2e8f0" stroke-width="0.8" x-show="getStatus(4)!=='implantation'"/>
                            <path d="M 17,54 C 15,57 15,62 17,64 C 19,65 21,65 23,63 C 25,60 21,54 17,54 Z" fill="#f43f5e40" stroke="#f43f5e" stroke-width="1" x-show="getStatus(4)==='caries'"/>
                            <path d="M 12,48 L 16,56 L 24,56 L 28,48 Z" fill="#10b98135" stroke="#10b981" stroke-width="1" x-show="getStatus(4)==='surgery'"/>
                            <path d="M 11,45 C 16,47 24,47 29,45" fill="none" stroke="#f97316" stroke-width="3" stroke-linecap="round" x-show="getStatus(4)==='gingivitis'"/>
                            <path d="M 6,32 C 10,22 30,22 34,32 C 30,36 10,36 6,32 Z" fill="#3b82f610" stroke="#3b82f6" stroke-width="1.5" stroke-dasharray="1,1" x-show="getStatus(4)==='periodontitis'"/>
                            <circle cx="20" cy="12" r="6" fill="#64748b15" stroke="#64748b" stroke-width="1" x-show="getStatus(4)==='periostitis'"/>
                            <circle cx="20" cy="54" r="3.5" fill="#8b5cf6" stroke="white" stroke-width="0.8" x-show="getStatus(4)==='implantation'"/>
                            <circle cx="20" cy="80" r="2.5" fill="#2563eb" x-show="selectedId===4"/>
                        </svg>
                        <svg viewBox="-2 -2 44 89" style="width:34px;height:76px;display:block;" x-show="getStatus(4)==='removal'">
                            <path d="M 13,45 C 11,30 14,18 16,14 C 18,14 21,25 21,30 C 22,22 25,18 26,18 C 27,18 29,32 27,45 Z" fill="none" stroke="#cbd5e1" stroke-width="1" stroke-dasharray="2,2"/>
                            <path d="M 12,44 C 12,46 11,50 11,53 C 11,57 14,65 17,66 C 18,66 19,64 20,64 C 21,64 22,66 23,66 C 26,65 29,57 29,53 C 29,50 28,46 28,44 Z" fill="none" stroke="#cbd5e1" stroke-width="1" stroke-dasharray="2,2"/>
                            <line x1="14" y1="48" x2="26" y2="62" stroke="#ef4444" stroke-width="2" stroke-linecap="round"/>
                            <line x1="26" y1="48" x2="14" y2="62" stroke="#ef4444" stroke-width="2" stroke-linecap="round"/>
                        </svg>
                    </div>
                    <div @click="selectTooth(5)"
                         :class="selectedId===5?'tooth-selected':''"
                         :style="selectedId===5?'border:2px solid #2563eb;background:#eff6ff;border-radius:10px;':'border:1px solid #B4D3F2;background:#fff;border-radius:10px;'+(getStatus(5)==='removal'?'opacity:0.45;':'')"
                         style="flex:1;min-width:44px;max-width:52px;display:flex;flex-direction:column;align-items:center;padding:5px 2px;cursor:pointer;transition:all .2s;">
                        <span style="font-size:10px;font-weight:700;color:#345E9C;margin-bottom:2px;">5</span>
                        <svg viewBox="-2 -2 44 89" style="width:34px;height:76px;display:block;overflow:visible;" x-show="getStatus(5)!=='removal'">
                            <g x-show="getStatus(5)==='implantation'">
                                <line x1="10" y1="44" x2="30" y2="44" stroke="#8b5cf6" stroke-width="2" opacity="0.3"/>
                                <path d="M 16,42 L 16,18 C 16,14 18,12 20,12 C 22,12 24,14 24,18 L 24,42 Z" fill="#8b5cf610" stroke="#8b5cf6" stroke-width="1.5"/>
                                <line x1="14" y1="22" x2="26" y2="22" stroke="#8b5cf6" stroke-width="1.5"/>
                                <line x1="15" y1="28" x2="25" y2="28" stroke="#8b5cf6" stroke-width="1.5"/>
                                <line x1="15" y1="34" x2="25" y2="34" stroke="#8b5cf6" stroke-width="1.5"/>
                            </g>
                            <path d="M 13,45 C 11,30 14,18 16,14 C 18,14 21,25 21,30 C 22,22 25,18 26,18 C 27,18 29,32 27,45 Z" x-show="getStatus(5)!=='implantation'" :fill="getColor(5).root" :stroke="getColor(5).rootStroke" stroke-width="1"/>
                            <path d="M 12,44 C 12,46 11,50 11,53 C 11,57 14,65 17,66 C 18,66 19,64 20,64 C 21,64 22,66 23,66 C 26,65 29,57 29,53 C 29,50 28,46 28,44 Z" :fill="getColor(5).crown" :stroke="getColor(5).stroke" :stroke-width="selectedId===5?'2':'1.2'"/>
                            <path d="M 15,48 C 15,58 25,58 25,48" fill="none" stroke="#e2e8f0" stroke-width="0.8" x-show="getStatus(5)!=='implantation'"/>
                            <path d="M 17,54 C 15,57 15,62 17,64 C 19,65 21,65 23,63 C 25,60 21,54 17,54 Z" fill="#f43f5e40" stroke="#f43f5e" stroke-width="1" x-show="getStatus(5)==='caries'"/>
                            <path d="M 12,48 L 16,56 L 24,56 L 28,48 Z" fill="#10b98135" stroke="#10b981" stroke-width="1" x-show="getStatus(5)==='surgery'"/>
                            <path d="M 11,45 C 16,47 24,47 29,45" fill="none" stroke="#f97316" stroke-width="3" stroke-linecap="round" x-show="getStatus(5)==='gingivitis'"/>
                            <path d="M 6,32 C 10,22 30,22 34,32 C 30,36 10,36 6,32 Z" fill="#3b82f610" stroke="#3b82f6" stroke-width="1.5" stroke-dasharray="1,1" x-show="getStatus(5)==='periodontitis'"/>
                            <circle cx="20" cy="12" r="6" fill="#64748b15" stroke="#64748b" stroke-width="1" x-show="getStatus(5)==='periostitis'"/>
                            <circle cx="20" cy="54" r="3.5" fill="#8b5cf6" stroke="white" stroke-width="0.8" x-show="getStatus(5)==='implantation'"/>
                            <circle cx="20" cy="80" r="2.5" fill="#2563eb" x-show="selectedId===5"/>
                        </svg>
                        <svg viewBox="-2 -2 44 89" style="width:34px;height:76px;display:block;" x-show="getStatus(5)==='removal'">
                            <path d="M 13,45 C 11,30 14,18 16,14 C 18,14 21,25 21,30 C 22,22 25,18 26,18 C 27,18 29,32 27,45 Z" fill="none" stroke="#cbd5e1" stroke-width="1" stroke-dasharray="2,2"/>
                            <path d="M 12,44 C 12,46 11,50 11,53 C 11,57 14,65 17,66 C 18,66 19,64 20,64 C 21,64 22,66 23,66 C 26,65 29,57 29,53 C 29,50 28,46 28,44 Z" fill="none" stroke="#cbd5e1" stroke-width="1" stroke-dasharray="2,2"/>
                            <line x1="14" y1="48" x2="26" y2="62" stroke="#ef4444" stroke-width="2" stroke-linecap="round"/>
                            <line x1="26" y1="48" x2="14" y2="62" stroke="#ef4444" stroke-width="2" stroke-linecap="round"/>
                        </svg>
                    </div>
                    <div @click="selectTooth(6)"
                         :class="selectedId===6?'tooth-selected':''"
                         :style="selectedId===6?'border:2px solid #2563eb;background:#eff6ff;border-radius:10px;':'border:1px solid #B4D3F2;background:#fff;border-radius:10px;'+(getStatus(6)==='removal'?'opacity:0.45;':'')"
                         style="flex:1;min-width:44px;max-width:52px;display:flex;flex-direction:column;align-items:center;padding:5px 2px;cursor:pointer;transition:all .2s;">
                        <span style="font-size:10px;font-weight:700;color:#345E9C;margin-bottom:2px;">6</span>
                        <svg viewBox="-2 -2 44 89" style="width:34px;height:76px;display:block;overflow:visible;" x-show="getStatus(6)!=='removal'">
                            <g x-show="getStatus(6)==='implantation'">
                                <line x1="10" y1="44" x2="30" y2="44" stroke="#8b5cf6" stroke-width="2" opacity="0.3"/>
                                <path d="M 16,42 L 16,18 C 16,14 18,12 20,12 C 22,12 24,14 24,18 L 24,42 Z" fill="#8b5cf610" stroke="#8b5cf6" stroke-width="1.5"/>
                                <line x1="14" y1="22" x2="26" y2="22" stroke="#8b5cf6" stroke-width="1.5"/>
                                <line x1="15" y1="28" x2="25" y2="28" stroke="#8b5cf6" stroke-width="1.5"/>
                                <line x1="15" y1="34" x2="25" y2="34" stroke="#8b5cf6" stroke-width="1.5"/>
                            </g>
                            <path d="M 14,45 C 13,32 17,12 20,6 C 23,12 27,32 26,45 Z" x-show="getStatus(6)!=='implantation'" :fill="getColor(6).root" :stroke="getColor(6).rootStroke" stroke-width="1"/>
                            <path d="M 13,44 C 13,47 12,52 14,58 C 15,61 17,65 20,67 C 23,65 25,61 26,58 C 28,52 27,47 27,44 Z" :fill="getColor(6).crown" :stroke="getColor(6).stroke" :stroke-width="selectedId===6?'2':'1.2'"/>
                            <path d="M 15,48 C 15,58 25,58 25,48" fill="none" stroke="#e2e8f0" stroke-width="0.8" x-show="getStatus(6)!=='implantation'"/>
                            <path d="M 17,54 C 15,57 15,62 17,64 C 19,65 21,65 23,63 C 25,60 21,54 17,54 Z" fill="#f43f5e40" stroke="#f43f5e" stroke-width="1" x-show="getStatus(6)==='caries'"/>
                            <path d="M 12,48 L 16,56 L 24,56 L 28,48 Z" fill="#10b98135" stroke="#10b981" stroke-width="1" x-show="getStatus(6)==='surgery'"/>
                            <path d="M 11,45 C 16,47 24,47 29,45" fill="none" stroke="#f97316" stroke-width="3" stroke-linecap="round" x-show="getStatus(6)==='gingivitis'"/>
                            <path d="M 6,32 C 10,22 30,22 34,32 C 30,36 10,36 6,32 Z" fill="#3b82f610" stroke="#3b82f6" stroke-width="1.5" stroke-dasharray="1,1" x-show="getStatus(6)==='periodontitis'"/>
                            <circle cx="20" cy="12" r="6" fill="#64748b15" stroke="#64748b" stroke-width="1" x-show="getStatus(6)==='periostitis'"/>
                            <circle cx="20" cy="54" r="3.5" fill="#8b5cf6" stroke="white" stroke-width="0.8" x-show="getStatus(6)==='implantation'"/>
                            <circle cx="20" cy="80" r="2.5" fill="#2563eb" x-show="selectedId===6"/>
                        </svg>
                        <svg viewBox="-2 -2 44 89" style="width:34px;height:76px;display:block;" x-show="getStatus(6)==='removal'">
                            <path d="M 14,45 C 13,32 17,12 20,6 C 23,12 27,32 26,45 Z" fill="none" stroke="#cbd5e1" stroke-width="1" stroke-dasharray="2,2"/>
                            <path d="M 13,44 C 13,47 12,52 14,58 C 15,61 17,65 20,67 C 23,65 25,61 26,58 C 28,52 27,47 27,44 Z" fill="none" stroke="#cbd5e1" stroke-width="1" stroke-dasharray="2,2"/>
                            <line x1="14" y1="48" x2="26" y2="62" stroke="#ef4444" stroke-width="2" stroke-linecap="round"/>
                            <line x1="26" y1="48" x2="14" y2="62" stroke="#ef4444" stroke-width="2" stroke-linecap="round"/>
                        </svg>
                    </div>
                    <div @click="selectTooth(7)"
                         :class="selectedId===7?'tooth-selected':''"
                         :style="selectedId===7?'border:2px solid #2563eb;background:#eff6ff;border-radius:10px;':'border:1px solid #B4D3F2;background:#fff;border-radius:10px;'+(getStatus(7)==='removal'?'opacity:0.45;':'')"
                         style="flex:1;min-width:44px;max-width:52px;display:flex;flex-direction:column;align-items:center;padding:5px 2px;cursor:pointer;transition:all .2s;">
                        <span style="font-size:10px;font-weight:700;color:#345E9C;margin-bottom:2px;">7</span>
                        <svg viewBox="-2 -2 44 89" style="width:34px;height:76px;display:block;overflow:visible;" x-show="getStatus(7)!=='removal'">
                            <g x-show="getStatus(7)==='implantation'">
                                <line x1="10" y1="44" x2="30" y2="44" stroke="#8b5cf6" stroke-width="2" opacity="0.3"/>
                                <path d="M 16,42 L 16,18 C 16,14 18,12 20,12 C 22,12 24,14 24,18 L 24,42 Z" fill="#8b5cf610" stroke="#8b5cf6" stroke-width="1.5"/>
                                <line x1="14" y1="22" x2="26" y2="22" stroke="#8b5cf6" stroke-width="1.5"/>
                                <line x1="15" y1="28" x2="25" y2="28" stroke="#8b5cf6" stroke-width="1.5"/>
                                <line x1="15" y1="34" x2="25" y2="34" stroke="#8b5cf6" stroke-width="1.5"/>
                            </g>
                            <path d="M 14,45 C 14,35 17,20 20,12 C 23,20 26,35 26,45 Z" x-show="getStatus(7)!=='implantation'" :fill="getColor(7).root" :stroke="getColor(7).rootStroke" stroke-width="1"/>
                            <path d="M 13,44 C 13,47 12,52 13,58 C 14,62 17,64 20,64 C 23,64 26,62 27,58 C 28,52 27,47 27,44 Z" :fill="getColor(7).crown" :stroke="getColor(7).stroke" :stroke-width="selectedId===7?'2':'1.2'"/>
                            <path d="M 15,48 C 15,58 25,58 25,48" fill="none" stroke="#e2e8f0" stroke-width="0.8" x-show="getStatus(7)!=='implantation'"/>
                            <path d="M 17,54 C 15,57 15,62 17,64 C 19,65 21,65 23,63 C 25,60 21,54 17,54 Z" fill="#f43f5e40" stroke="#f43f5e" stroke-width="1" x-show="getStatus(7)==='caries'"/>
                            <path d="M 12,48 L 16,56 L 24,56 L 28,48 Z" fill="#10b98135" stroke="#10b981" stroke-width="1" x-show="getStatus(7)==='surgery'"/>
                            <path d="M 11,45 C 16,47 24,47 29,45" fill="none" stroke="#f97316" stroke-width="3" stroke-linecap="round" x-show="getStatus(7)==='gingivitis'"/>
                            <path d="M 6,32 C 10,22 30,22 34,32 C 30,36 10,36 6,32 Z" fill="#3b82f610" stroke="#3b82f6" stroke-width="1.5" stroke-dasharray="1,1" x-show="getStatus(7)==='periodontitis'"/>
                            <circle cx="20" cy="12" r="6" fill="#64748b15" stroke="#64748b" stroke-width="1" x-show="getStatus(7)==='periostitis'"/>
                            <circle cx="20" cy="54" r="3.5" fill="#8b5cf6" stroke="white" stroke-width="0.8" x-show="getStatus(7)==='implantation'"/>
                            <circle cx="20" cy="80" r="2.5" fill="#2563eb" x-show="selectedId===7"/>
                        </svg>
                        <svg viewBox="-2 -2 44 89" style="width:34px;height:76px;display:block;" x-show="getStatus(7)==='removal'">
                            <path d="M 14,45 C 14,35 17,20 20,12 C 23,20 26,35 26,45 Z" fill="none" stroke="#cbd5e1" stroke-width="1" stroke-dasharray="2,2"/>
                            <path d="M 13,44 C 13,47 12,52 13,58 C 14,62 17,64 20,64 C 23,64 26,62 27,58 C 28,52 27,47 27,44 Z" fill="none" stroke="#cbd5e1" stroke-width="1" stroke-dasharray="2,2"/>
                            <line x1="14" y1="48" x2="26" y2="62" stroke="#ef4444" stroke-width="2" stroke-linecap="round"/>
                            <line x1="26" y1="48" x2="14" y2="62" stroke="#ef4444" stroke-width="2" stroke-linecap="round"/>
                        </svg>
                    </div>
                    <div @click="selectTooth(8)"
                         :class="selectedId===8?'tooth-selected':''"
                         :style="selectedId===8?'border:2px solid #2563eb;background:#eff6ff;border-radius:10px;':'border:1px solid #B4D3F2;background:#fff;border-radius:10px;'+(getStatus(8)==='removal'?'opacity:0.45;':'')"
                         style="flex:1;min-width:44px;max-width:52px;display:flex;flex-direction:column;align-items:center;padding:5px 2px;cursor:pointer;transition:all .2s;">
                        <span style="font-size:10px;font-weight:700;color:#345E9C;margin-bottom:2px;">8</span>
                        <svg viewBox="-2 -2 44 89" style="width:34px;height:76px;display:block;overflow:visible;" x-show="getStatus(8)!=='removal'">
                            <g x-show="getStatus(8)==='implantation'">
                                <line x1="10" y1="44" x2="30" y2="44" stroke="#8b5cf6" stroke-width="2" opacity="0.3"/>
                                <path d="M 16,42 L 16,18 C 16,14 18,12 20,12 C 22,12 24,14 24,18 L 24,42 Z" fill="#8b5cf610" stroke="#8b5cf6" stroke-width="1.5"/>
                                <line x1="14" y1="22" x2="26" y2="22" stroke="#8b5cf6" stroke-width="1.5"/>
                                <line x1="15" y1="28" x2="25" y2="28" stroke="#8b5cf6" stroke-width="1.5"/>
                                <line x1="15" y1="34" x2="25" y2="34" stroke="#8b5cf6" stroke-width="1.5"/>
                            </g>
                            <path d="M 14,45 C 14,35 17,20 20,12 C 23,20 26,35 26,45 Z" x-show="getStatus(8)!=='implantation'" :fill="getColor(8).root" :stroke="getColor(8).rootStroke" stroke-width="1"/>
                            <path d="M 13,44 C 13,47 12,52 13,58 C 14,62 17,64 20,64 C 23,64 26,62 27,58 C 28,52 27,47 27,44 Z" :fill="getColor(8).crown" :stroke="getColor(8).stroke" :stroke-width="selectedId===8?'2':'1.2'"/>
                            <path d="M 15,48 C 15,58 25,58 25,48" fill="none" stroke="#e2e8f0" stroke-width="0.8" x-show="getStatus(8)!=='implantation'"/>
                            <path d="M 17,54 C 15,57 15,62 17,64 C 19,65 21,65 23,63 C 25,60 21,54 17,54 Z" fill="#f43f5e40" stroke="#f43f5e" stroke-width="1" x-show="getStatus(8)==='caries'"/>
                            <path d="M 12,48 L 16,56 L 24,56 L 28,48 Z" fill="#10b98135" stroke="#10b981" stroke-width="1" x-show="getStatus(8)==='surgery'"/>
                            <path d="M 11,45 C 16,47 24,47 29,45" fill="none" stroke="#f97316" stroke-width="3" stroke-linecap="round" x-show="getStatus(8)==='gingivitis'"/>
                            <path d="M 6,32 C 10,22 30,22 34,32 C 30,36 10,36 6,32 Z" fill="#3b82f610" stroke="#3b82f6" stroke-width="1.5" stroke-dasharray="1,1" x-show="getStatus(8)==='periodontitis'"/>
                            <circle cx="20" cy="12" r="6" fill="#64748b15" stroke="#64748b" stroke-width="1" x-show="getStatus(8)==='periostitis'"/>
                            <circle cx="20" cy="54" r="3.5" fill="#8b5cf6" stroke="white" stroke-width="0.8" x-show="getStatus(8)==='implantation'"/>
                            <circle cx="20" cy="80" r="2.5" fill="#2563eb" x-show="selectedId===8"/>
                        </svg>
                        <svg viewBox="-2 -2 44 89" style="width:34px;height:76px;display:block;" x-show="getStatus(8)==='removal'">
                            <path d="M 14,45 C 14,35 17,20 20,12 C 23,20 26,35 26,45 Z" fill="none" stroke="#cbd5e1" stroke-width="1" stroke-dasharray="2,2"/>
                            <path d="M 13,44 C 13,47 12,52 13,58 C 14,62 17,64 20,64 C 23,64 26,62 27,58 C 28,52 27,47 27,44 Z" fill="none" stroke="#cbd5e1" stroke-width="1" stroke-dasharray="2,2"/>
                            <line x1="14" y1="48" x2="26" y2="62" stroke="#ef4444" stroke-width="2" stroke-linecap="round"/>
                            <line x1="26" y1="48" x2="14" y2="62" stroke="#ef4444" stroke-width="2" stroke-linecap="round"/>
                        </svg>
                    </div>
                    <div @click="selectTooth(9)"
                         :class="selectedId===9?'tooth-selected':''"
                         :style="selectedId===9?'border:2px solid #2563eb;background:#eff6ff;border-radius:10px;':'border:1px solid #B4D3F2;background:#fff;border-radius:10px;'+(getStatus(9)==='removal'?'opacity:0.45;':'')"
                         style="flex:1;min-width:44px;max-width:52px;display:flex;flex-direction:column;align-items:center;padding:5px 2px;cursor:pointer;transition:all .2s;">
                        <span style="font-size:10px;font-weight:700;color:#345E9C;margin-bottom:2px;">9</span>
                        <svg viewBox="-2 -2 44 89" style="width:34px;height:76px;display:block;overflow:visible;" x-show="getStatus(9)!=='removal'">
                            <g x-show="getStatus(9)==='implantation'">
                                <line x1="10" y1="44" x2="30" y2="44" stroke="#8b5cf6" stroke-width="2" opacity="0.3"/>
                                <path d="M 16,42 L 16,18 C 16,14 18,12 20,12 C 22,12 24,14 24,18 L 24,42 Z" fill="#8b5cf610" stroke="#8b5cf6" stroke-width="1.5"/>
                                <line x1="14" y1="22" x2="26" y2="22" stroke="#8b5cf6" stroke-width="1.5"/>
                                <line x1="15" y1="28" x2="25" y2="28" stroke="#8b5cf6" stroke-width="1.5"/>
                                <line x1="15" y1="34" x2="25" y2="34" stroke="#8b5cf6" stroke-width="1.5"/>
                            </g>
                            <path d="M 14,45 C 14,35 17,20 20,12 C 23,20 26,35 26,45 Z" x-show="getStatus(9)!=='implantation'" :fill="getColor(9).root" :stroke="getColor(9).rootStroke" stroke-width="1"/>
                            <path d="M 13,44 C 13,47 12,52 13,58 C 14,62 17,64 20,64 C 23,64 26,62 27,58 C 28,52 27,47 27,44 Z" :fill="getColor(9).crown" :stroke="getColor(9).stroke" :stroke-width="selectedId===9?'2':'1.2'"/>
                            <path d="M 15,48 C 15,58 25,58 25,48" fill="none" stroke="#e2e8f0" stroke-width="0.8" x-show="getStatus(9)!=='implantation'"/>
                            <path d="M 17,54 C 15,57 15,62 17,64 C 19,65 21,65 23,63 C 25,60 21,54 17,54 Z" fill="#f43f5e40" stroke="#f43f5e" stroke-width="1" x-show="getStatus(9)==='caries'"/>
                            <path d="M 12,48 L 16,56 L 24,56 L 28,48 Z" fill="#10b98135" stroke="#10b981" stroke-width="1" x-show="getStatus(9)==='surgery'"/>
                            <path d="M 11,45 C 16,47 24,47 29,45" fill="none" stroke="#f97316" stroke-width="3" stroke-linecap="round" x-show="getStatus(9)==='gingivitis'"/>
                            <path d="M 6,32 C 10,22 30,22 34,32 C 30,36 10,36 6,32 Z" fill="#3b82f610" stroke="#3b82f6" stroke-width="1.5" stroke-dasharray="1,1" x-show="getStatus(9)==='periodontitis'"/>
                            <circle cx="20" cy="12" r="6" fill="#64748b15" stroke="#64748b" stroke-width="1" x-show="getStatus(9)==='periostitis'"/>
                            <circle cx="20" cy="54" r="3.5" fill="#8b5cf6" stroke="white" stroke-width="0.8" x-show="getStatus(9)==='implantation'"/>
                            <circle cx="20" cy="80" r="2.5" fill="#2563eb" x-show="selectedId===9"/>
                        </svg>
                        <svg viewBox="-2 -2 44 89" style="width:34px;height:76px;display:block;" x-show="getStatus(9)==='removal'">
                            <path d="M 14,45 C 14,35 17,20 20,12 C 23,20 26,35 26,45 Z" fill="none" stroke="#cbd5e1" stroke-width="1" stroke-dasharray="2,2"/>
                            <path d="M 13,44 C 13,47 12,52 13,58 C 14,62 17,64 20,64 C 23,64 26,62 27,58 C 28,52 27,47 27,44 Z" fill="none" stroke="#cbd5e1" stroke-width="1" stroke-dasharray="2,2"/>
                            <line x1="14" y1="48" x2="26" y2="62" stroke="#ef4444" stroke-width="2" stroke-linecap="round"/>
                            <line x1="26" y1="48" x2="14" y2="62" stroke="#ef4444" stroke-width="2" stroke-linecap="round"/>
                        </svg>
                    </div>
                    <div @click="selectTooth(10)"
                         :class="selectedId===10?'tooth-selected':''"
                         :style="selectedId===10?'border:2px solid #2563eb;background:#eff6ff;border-radius:10px;':'border:1px solid #B4D3F2;background:#fff;border-radius:10px;'+(getStatus(10)==='removal'?'opacity:0.45;':'')"
                         style="flex:1;min-width:44px;max-width:52px;display:flex;flex-direction:column;align-items:center;padding:5px 2px;cursor:pointer;transition:all .2s;">
                        <span style="font-size:10px;font-weight:700;color:#345E9C;margin-bottom:2px;">10</span>
                        <svg viewBox="-2 -2 44 89" style="width:34px;height:76px;display:block;overflow:visible;" x-show="getStatus(10)!=='removal'">
                            <g x-show="getStatus(10)==='implantation'">
                                <line x1="10" y1="44" x2="30" y2="44" stroke="#8b5cf6" stroke-width="2" opacity="0.3"/>
                                <path d="M 16,42 L 16,18 C 16,14 18,12 20,12 C 22,12 24,14 24,18 L 24,42 Z" fill="#8b5cf610" stroke="#8b5cf6" stroke-width="1.5"/>
                                <line x1="14" y1="22" x2="26" y2="22" stroke="#8b5cf6" stroke-width="1.5"/>
                                <line x1="15" y1="28" x2="25" y2="28" stroke="#8b5cf6" stroke-width="1.5"/>
                                <line x1="15" y1="34" x2="25" y2="34" stroke="#8b5cf6" stroke-width="1.5"/>
                            </g>
                            <path d="M 14,45 C 14,35 17,20 20,12 C 23,20 26,35 26,45 Z" x-show="getStatus(10)!=='implantation'" :fill="getColor(10).root" :stroke="getColor(10).rootStroke" stroke-width="1"/>
                            <path d="M 13,44 C 13,47 12,52 13,58 C 14,62 17,64 20,64 C 23,64 26,62 27,58 C 28,52 27,47 27,44 Z" :fill="getColor(10).crown" :stroke="getColor(10).stroke" :stroke-width="selectedId===10?'2':'1.2'"/>
                            <path d="M 15,48 C 15,58 25,58 25,48" fill="none" stroke="#e2e8f0" stroke-width="0.8" x-show="getStatus(10)!=='implantation'"/>
                            <path d="M 17,54 C 15,57 15,62 17,64 C 19,65 21,65 23,63 C 25,60 21,54 17,54 Z" fill="#f43f5e40" stroke="#f43f5e" stroke-width="1" x-show="getStatus(10)==='caries'"/>
                            <path d="M 12,48 L 16,56 L 24,56 L 28,48 Z" fill="#10b98135" stroke="#10b981" stroke-width="1" x-show="getStatus(10)==='surgery'"/>
                            <path d="M 11,45 C 16,47 24,47 29,45" fill="none" stroke="#f97316" stroke-width="3" stroke-linecap="round" x-show="getStatus(10)==='gingivitis'"/>
                            <path d="M 6,32 C 10,22 30,22 34,32 C 30,36 10,36 6,32 Z" fill="#3b82f610" stroke="#3b82f6" stroke-width="1.5" stroke-dasharray="1,1" x-show="getStatus(10)==='periodontitis'"/>
                            <circle cx="20" cy="12" r="6" fill="#64748b15" stroke="#64748b" stroke-width="1" x-show="getStatus(10)==='periostitis'"/>
                            <circle cx="20" cy="54" r="3.5" fill="#8b5cf6" stroke="white" stroke-width="0.8" x-show="getStatus(10)==='implantation'"/>
                            <circle cx="20" cy="80" r="2.5" fill="#2563eb" x-show="selectedId===10"/>
                        </svg>
                        <svg viewBox="-2 -2 44 89" style="width:34px;height:76px;display:block;" x-show="getStatus(10)==='removal'">
                            <path d="M 14,45 C 14,35 17,20 20,12 C 23,20 26,35 26,45 Z" fill="none" stroke="#cbd5e1" stroke-width="1" stroke-dasharray="2,2"/>
                            <path d="M 13,44 C 13,47 12,52 13,58 C 14,62 17,64 20,64 C 23,64 26,62 27,58 C 28,52 27,47 27,44 Z" fill="none" stroke="#cbd5e1" stroke-width="1" stroke-dasharray="2,2"/>
                            <line x1="14" y1="48" x2="26" y2="62" stroke="#ef4444" stroke-width="2" stroke-linecap="round"/>
                            <line x1="26" y1="48" x2="14" y2="62" stroke="#ef4444" stroke-width="2" stroke-linecap="round"/>
                        </svg>
                    </div>
                    <div @click="selectTooth(11)"
                         :class="selectedId===11?'tooth-selected':''"
                         :style="selectedId===11?'border:2px solid #2563eb;background:#eff6ff;border-radius:10px;':'border:1px solid #B4D3F2;background:#fff;border-radius:10px;'+(getStatus(11)==='removal'?'opacity:0.45;':'')"
                         style="flex:1;min-width:44px;max-width:52px;display:flex;flex-direction:column;align-items:center;padding:5px 2px;cursor:pointer;transition:all .2s;">
                        <span style="font-size:10px;font-weight:700;color:#345E9C;margin-bottom:2px;">11</span>
                        <svg viewBox="-2 -2 44 89" style="width:34px;height:76px;display:block;overflow:visible;" x-show="getStatus(11)!=='removal'">
                            <g x-show="getStatus(11)==='implantation'">
                                <line x1="10" y1="44" x2="30" y2="44" stroke="#8b5cf6" stroke-width="2" opacity="0.3"/>
                                <path d="M 16,42 L 16,18 C 16,14 18,12 20,12 C 22,12 24,14 24,18 L 24,42 Z" fill="#8b5cf610" stroke="#8b5cf6" stroke-width="1.5"/>
                                <line x1="14" y1="22" x2="26" y2="22" stroke="#8b5cf6" stroke-width="1.5"/>
                                <line x1="15" y1="28" x2="25" y2="28" stroke="#8b5cf6" stroke-width="1.5"/>
                                <line x1="15" y1="34" x2="25" y2="34" stroke="#8b5cf6" stroke-width="1.5"/>
                            </g>
                            <path d="M 14,45 C 13,32 17,12 20,6 C 23,12 27,32 26,45 Z" x-show="getStatus(11)!=='implantation'" :fill="getColor(11).root" :stroke="getColor(11).rootStroke" stroke-width="1"/>
                            <path d="M 13,44 C 13,47 12,52 14,58 C 15,61 17,65 20,67 C 23,65 25,61 26,58 C 28,52 27,47 27,44 Z" :fill="getColor(11).crown" :stroke="getColor(11).stroke" :stroke-width="selectedId===11?'2':'1.2'"/>
                            <path d="M 15,48 C 15,58 25,58 25,48" fill="none" stroke="#e2e8f0" stroke-width="0.8" x-show="getStatus(11)!=='implantation'"/>
                            <path d="M 17,54 C 15,57 15,62 17,64 C 19,65 21,65 23,63 C 25,60 21,54 17,54 Z" fill="#f43f5e40" stroke="#f43f5e" stroke-width="1" x-show="getStatus(11)==='caries'"/>
                            <path d="M 12,48 L 16,56 L 24,56 L 28,48 Z" fill="#10b98135" stroke="#10b981" stroke-width="1" x-show="getStatus(11)==='surgery'"/>
                            <path d="M 11,45 C 16,47 24,47 29,45" fill="none" stroke="#f97316" stroke-width="3" stroke-linecap="round" x-show="getStatus(11)==='gingivitis'"/>
                            <path d="M 6,32 C 10,22 30,22 34,32 C 30,36 10,36 6,32 Z" fill="#3b82f610" stroke="#3b82f6" stroke-width="1.5" stroke-dasharray="1,1" x-show="getStatus(11)==='periodontitis'"/>
                            <circle cx="20" cy="12" r="6" fill="#64748b15" stroke="#64748b" stroke-width="1" x-show="getStatus(11)==='periostitis'"/>
                            <circle cx="20" cy="54" r="3.5" fill="#8b5cf6" stroke="white" stroke-width="0.8" x-show="getStatus(11)==='implantation'"/>
                            <circle cx="20" cy="80" r="2.5" fill="#2563eb" x-show="selectedId===11"/>
                        </svg>
                        <svg viewBox="-2 -2 44 89" style="width:34px;height:76px;display:block;" x-show="getStatus(11)==='removal'">
                            <path d="M 14,45 C 13,32 17,12 20,6 C 23,12 27,32 26,45 Z" fill="none" stroke="#cbd5e1" stroke-width="1" stroke-dasharray="2,2"/>
                            <path d="M 13,44 C 13,47 12,52 14,58 C 15,61 17,65 20,67 C 23,65 25,61 26,58 C 28,52 27,47 27,44 Z" fill="none" stroke="#cbd5e1" stroke-width="1" stroke-dasharray="2,2"/>
                            <line x1="14" y1="48" x2="26" y2="62" stroke="#ef4444" stroke-width="2" stroke-linecap="round"/>
                            <line x1="26" y1="48" x2="14" y2="62" stroke="#ef4444" stroke-width="2" stroke-linecap="round"/>
                        </svg>
                    </div>
                    <div @click="selectTooth(12)"
                         :class="selectedId===12?'tooth-selected':''"
                         :style="selectedId===12?'border:2px solid #2563eb;background:#eff6ff;border-radius:10px;':'border:1px solid #B4D3F2;background:#fff;border-radius:10px;'+(getStatus(12)==='removal'?'opacity:0.45;':'')"
                         style="flex:1;min-width:44px;max-width:52px;display:flex;flex-direction:column;align-items:center;padding:5px 2px;cursor:pointer;transition:all .2s;">
                        <span style="font-size:10px;font-weight:700;color:#345E9C;margin-bottom:2px;">12</span>
                        <svg viewBox="-2 -2 44 89" style="width:34px;height:76px;display:block;overflow:visible;" x-show="getStatus(12)!=='removal'">
                            <g x-show="getStatus(12)==='implantation'">
                                <line x1="10" y1="44" x2="30" y2="44" stroke="#8b5cf6" stroke-width="2" opacity="0.3"/>
                                <path d="M 16,42 L 16,18 C 16,14 18,12 20,12 C 22,12 24,14 24,18 L 24,42 Z" fill="#8b5cf610" stroke="#8b5cf6" stroke-width="1.5"/>
                                <line x1="14" y1="22" x2="26" y2="22" stroke="#8b5cf6" stroke-width="1.5"/>
                                <line x1="15" y1="28" x2="25" y2="28" stroke="#8b5cf6" stroke-width="1.5"/>
                                <line x1="15" y1="34" x2="25" y2="34" stroke="#8b5cf6" stroke-width="1.5"/>
                            </g>
                            <path d="M 13,45 C 11,30 14,18 16,14 C 18,14 21,25 21,30 C 22,22 25,18 26,18 C 27,18 29,32 27,45 Z" x-show="getStatus(12)!=='implantation'" :fill="getColor(12).root" :stroke="getColor(12).rootStroke" stroke-width="1"/>
                            <path d="M 12,44 C 12,46 11,50 11,53 C 11,57 14,65 17,66 C 18,66 19,64 20,64 C 21,64 22,66 23,66 C 26,65 29,57 29,53 C 29,50 28,46 28,44 Z" :fill="getColor(12).crown" :stroke="getColor(12).stroke" :stroke-width="selectedId===12?'2':'1.2'"/>
                            <path d="M 15,48 C 15,58 25,58 25,48" fill="none" stroke="#e2e8f0" stroke-width="0.8" x-show="getStatus(12)!=='implantation'"/>
                            <path d="M 17,54 C 15,57 15,62 17,64 C 19,65 21,65 23,63 C 25,60 21,54 17,54 Z" fill="#f43f5e40" stroke="#f43f5e" stroke-width="1" x-show="getStatus(12)==='caries'"/>
                            <path d="M 12,48 L 16,56 L 24,56 L 28,48 Z" fill="#10b98135" stroke="#10b981" stroke-width="1" x-show="getStatus(12)==='surgery'"/>
                            <path d="M 11,45 C 16,47 24,47 29,45" fill="none" stroke="#f97316" stroke-width="3" stroke-linecap="round" x-show="getStatus(12)==='gingivitis'"/>
                            <path d="M 6,32 C 10,22 30,22 34,32 C 30,36 10,36 6,32 Z" fill="#3b82f610" stroke="#3b82f6" stroke-width="1.5" stroke-dasharray="1,1" x-show="getStatus(12)==='periodontitis'"/>
                            <circle cx="20" cy="12" r="6" fill="#64748b15" stroke="#64748b" stroke-width="1" x-show="getStatus(12)==='periostitis'"/>
                            <circle cx="20" cy="54" r="3.5" fill="#8b5cf6" stroke="white" stroke-width="0.8" x-show="getStatus(12)==='implantation'"/>
                            <circle cx="20" cy="80" r="2.5" fill="#2563eb" x-show="selectedId===12"/>
                        </svg>
                        <svg viewBox="-2 -2 44 89" style="width:34px;height:76px;display:block;" x-show="getStatus(12)==='removal'">
                            <path d="M 13,45 C 11,30 14,18 16,14 C 18,14 21,25 21,30 C 22,22 25,18 26,18 C 27,18 29,32 27,45 Z" fill="none" stroke="#cbd5e1" stroke-width="1" stroke-dasharray="2,2"/>
                            <path d="M 12,44 C 12,46 11,50 11,53 C 11,57 14,65 17,66 C 18,66 19,64 20,64 C 21,64 22,66 23,66 C 26,65 29,57 29,53 C 29,50 28,46 28,44 Z" fill="none" stroke="#cbd5e1" stroke-width="1" stroke-dasharray="2,2"/>
                            <line x1="14" y1="48" x2="26" y2="62" stroke="#ef4444" stroke-width="2" stroke-linecap="round"/>
                            <line x1="26" y1="48" x2="14" y2="62" stroke="#ef4444" stroke-width="2" stroke-linecap="round"/>
                        </svg>
                    </div>
                    <div @click="selectTooth(13)"
                         :class="selectedId===13?'tooth-selected':''"
                         :style="selectedId===13?'border:2px solid #2563eb;background:#eff6ff;border-radius:10px;':'border:1px solid #B4D3F2;background:#fff;border-radius:10px;'+(getStatus(13)==='removal'?'opacity:0.45;':'')"
                         style="flex:1;min-width:44px;max-width:52px;display:flex;flex-direction:column;align-items:center;padding:5px 2px;cursor:pointer;transition:all .2s;">
                        <span style="font-size:10px;font-weight:700;color:#345E9C;margin-bottom:2px;">13</span>
                        <svg viewBox="-2 -2 44 89" style="width:34px;height:76px;display:block;overflow:visible;" x-show="getStatus(13)!=='removal'">
                            <g x-show="getStatus(13)==='implantation'">
                                <line x1="10" y1="44" x2="30" y2="44" stroke="#8b5cf6" stroke-width="2" opacity="0.3"/>
                                <path d="M 16,42 L 16,18 C 16,14 18,12 20,12 C 22,12 24,14 24,18 L 24,42 Z" fill="#8b5cf610" stroke="#8b5cf6" stroke-width="1.5"/>
                                <line x1="14" y1="22" x2="26" y2="22" stroke="#8b5cf6" stroke-width="1.5"/>
                                <line x1="15" y1="28" x2="25" y2="28" stroke="#8b5cf6" stroke-width="1.5"/>
                                <line x1="15" y1="34" x2="25" y2="34" stroke="#8b5cf6" stroke-width="1.5"/>
                            </g>
                            <path d="M 13,45 C 11,30 14,18 16,14 C 18,14 21,25 21,30 C 22,22 25,18 26,18 C 27,18 29,32 27,45 Z" x-show="getStatus(13)!=='implantation'" :fill="getColor(13).root" :stroke="getColor(13).rootStroke" stroke-width="1"/>
                            <path d="M 12,44 C 12,46 11,50 11,53 C 11,57 14,65 17,66 C 18,66 19,64 20,64 C 21,64 22,66 23,66 C 26,65 29,57 29,53 C 29,50 28,46 28,44 Z" :fill="getColor(13).crown" :stroke="getColor(13).stroke" :stroke-width="selectedId===13?'2':'1.2'"/>
                            <path d="M 15,48 C 15,58 25,58 25,48" fill="none" stroke="#e2e8f0" stroke-width="0.8" x-show="getStatus(13)!=='implantation'"/>
                            <path d="M 17,54 C 15,57 15,62 17,64 C 19,65 21,65 23,63 C 25,60 21,54 17,54 Z" fill="#f43f5e40" stroke="#f43f5e" stroke-width="1" x-show="getStatus(13)==='caries'"/>
                            <path d="M 12,48 L 16,56 L 24,56 L 28,48 Z" fill="#10b98135" stroke="#10b981" stroke-width="1" x-show="getStatus(13)==='surgery'"/>
                            <path d="M 11,45 C 16,47 24,47 29,45" fill="none" stroke="#f97316" stroke-width="3" stroke-linecap="round" x-show="getStatus(13)==='gingivitis'"/>
                            <path d="M 6,32 C 10,22 30,22 34,32 C 30,36 10,36 6,32 Z" fill="#3b82f610" stroke="#3b82f6" stroke-width="1.5" stroke-dasharray="1,1" x-show="getStatus(13)==='periodontitis'"/>
                            <circle cx="20" cy="12" r="6" fill="#64748b15" stroke="#64748b" stroke-width="1" x-show="getStatus(13)==='periostitis'"/>
                            <circle cx="20" cy="54" r="3.5" fill="#8b5cf6" stroke="white" stroke-width="0.8" x-show="getStatus(13)==='implantation'"/>
                            <circle cx="20" cy="80" r="2.5" fill="#2563eb" x-show="selectedId===13"/>
                        </svg>
                        <svg viewBox="-2 -2 44 89" style="width:34px;height:76px;display:block;" x-show="getStatus(13)==='removal'">
                            <path d="M 13,45 C 11,30 14,18 16,14 C 18,14 21,25 21,30 C 22,22 25,18 26,18 C 27,18 29,32 27,45 Z" fill="none" stroke="#cbd5e1" stroke-width="1" stroke-dasharray="2,2"/>
                            <path d="M 12,44 C 12,46 11,50 11,53 C 11,57 14,65 17,66 C 18,66 19,64 20,64 C 21,64 22,66 23,66 C 26,65 29,57 29,53 C 29,50 28,46 28,44 Z" fill="none" stroke="#cbd5e1" stroke-width="1" stroke-dasharray="2,2"/>
                            <line x1="14" y1="48" x2="26" y2="62" stroke="#ef4444" stroke-width="2" stroke-linecap="round"/>
                            <line x1="26" y1="48" x2="14" y2="62" stroke="#ef4444" stroke-width="2" stroke-linecap="round"/>
                        </svg>
                    </div>
                    <div @click="selectTooth(14)"
                         :class="selectedId===14?'tooth-selected':''"
                         :style="selectedId===14?'border:2px solid #2563eb;background:#eff6ff;border-radius:10px;':'border:1px solid #B4D3F2;background:#fff;border-radius:10px;'+(getStatus(14)==='removal'?'opacity:0.45;':'')"
                         style="flex:1;min-width:44px;max-width:52px;display:flex;flex-direction:column;align-items:center;padding:5px 2px;cursor:pointer;transition:all .2s;">
                        <span style="font-size:10px;font-weight:700;color:#345E9C;margin-bottom:2px;">14</span>
                        <svg viewBox="-2 -2 44 89" style="width:34px;height:76px;display:block;overflow:visible;" x-show="getStatus(14)!=='removal'">
                            <g x-show="getStatus(14)==='implantation'">
                                <line x1="10" y1="44" x2="30" y2="44" stroke="#8b5cf6" stroke-width="2" opacity="0.3"/>
                                <path d="M 16,42 L 16,18 C 16,14 18,12 20,12 C 22,12 24,14 24,18 L 24,42 Z" fill="#8b5cf610" stroke="#8b5cf6" stroke-width="1.5"/>
                                <line x1="14" y1="22" x2="26" y2="22" stroke="#8b5cf6" stroke-width="1.5"/>
                                <line x1="15" y1="28" x2="25" y2="28" stroke="#8b5cf6" stroke-width="1.5"/>
                                <line x1="15" y1="34" x2="25" y2="34" stroke="#8b5cf6" stroke-width="1.5"/>
                            </g>
                            <path d="M 12,45 C 10,32 6,24 8,15 C 9,10 14,12 16,28 C 17,14 21,10 23,12 C 25,14 29,26 28,45 C 24,47 16,47 12,45 Z" x-show="getStatus(14)!=='implantation'" :fill="getColor(14).root" :stroke="getColor(14).rootStroke" stroke-width="1"/>
                            <path d="M 11,44 C 11,46 9,50 9,54 C 9,58 11,66 14,68 C 16,69 18,65 20,65 C 22,65 24,69 26,68 C 29,66 31,58 31,54 C 31,50 29,46 29,44 C 25,46 15,46 11,44 Z" :fill="getColor(14).crown" :stroke="getColor(14).stroke" :stroke-width="selectedId===14?'2':'1.2'"/>
                            <path d="M 15,48 C 15,58 25,58 25,48" fill="none" stroke="#e2e8f0" stroke-width="0.8" x-show="getStatus(14)!=='implantation'"/>
                            <path d="M 17,54 C 15,57 15,62 17,64 C 19,65 21,65 23,63 C 25,60 21,54 17,54 Z" fill="#f43f5e40" stroke="#f43f5e" stroke-width="1" x-show="getStatus(14)==='caries'"/>
                            <path d="M 12,48 L 16,56 L 24,56 L 28,48 Z" fill="#10b98135" stroke="#10b981" stroke-width="1" x-show="getStatus(14)==='surgery'"/>
                            <path d="M 11,45 C 16,47 24,47 29,45" fill="none" stroke="#f97316" stroke-width="3" stroke-linecap="round" x-show="getStatus(14)==='gingivitis'"/>
                            <path d="M 6,32 C 10,22 30,22 34,32 C 30,36 10,36 6,32 Z" fill="#3b82f610" stroke="#3b82f6" stroke-width="1.5" stroke-dasharray="1,1" x-show="getStatus(14)==='periodontitis'"/>
                            <circle cx="20" cy="12" r="6" fill="#64748b15" stroke="#64748b" stroke-width="1" x-show="getStatus(14)==='periostitis'"/>
                            <circle cx="20" cy="54" r="3.5" fill="#8b5cf6" stroke="white" stroke-width="0.8" x-show="getStatus(14)==='implantation'"/>
                            <circle cx="20" cy="80" r="2.5" fill="#2563eb" x-show="selectedId===14"/>
                        </svg>
                        <svg viewBox="-2 -2 44 89" style="width:34px;height:76px;display:block;" x-show="getStatus(14)==='removal'">
                            <path d="M 12,45 C 10,32 6,24 8,15 C 9,10 14,12 16,28 C 17,14 21,10 23,12 C 25,14 29,26 28,45 C 24,47 16,47 12,45 Z" fill="none" stroke="#cbd5e1" stroke-width="1" stroke-dasharray="2,2"/>
                            <path d="M 11,44 C 11,46 9,50 9,54 C 9,58 11,66 14,68 C 16,69 18,65 20,65 C 22,65 24,69 26,68 C 29,66 31,58 31,54 C 31,50 29,46 29,44 C 25,46 15,46 11,44 Z" fill="none" stroke="#cbd5e1" stroke-width="1" stroke-dasharray="2,2"/>
                            <line x1="14" y1="48" x2="26" y2="62" stroke="#ef4444" stroke-width="2" stroke-linecap="round"/>
                            <line x1="26" y1="48" x2="14" y2="62" stroke="#ef4444" stroke-width="2" stroke-linecap="round"/>
                        </svg>
                    </div>
                    <div @click="selectTooth(15)"
                         :class="selectedId===15?'tooth-selected':''"
                         :style="selectedId===15?'border:2px solid #2563eb;background:#eff6ff;border-radius:10px;':'border:1px solid #B4D3F2;background:#fff;border-radius:10px;'+(getStatus(15)==='removal'?'opacity:0.45;':'')"
                         style="flex:1;min-width:44px;max-width:52px;display:flex;flex-direction:column;align-items:center;padding:5px 2px;cursor:pointer;transition:all .2s;">
                        <span style="font-size:10px;font-weight:700;color:#345E9C;margin-bottom:2px;">15</span>
                        <svg viewBox="-2 -2 44 89" style="width:34px;height:76px;display:block;overflow:visible;" x-show="getStatus(15)!=='removal'">
                            <g x-show="getStatus(15)==='implantation'">
                                <line x1="10" y1="44" x2="30" y2="44" stroke="#8b5cf6" stroke-width="2" opacity="0.3"/>
                                <path d="M 16,42 L 16,18 C 16,14 18,12 20,12 C 22,12 24,14 24,18 L 24,42 Z" fill="#8b5cf610" stroke="#8b5cf6" stroke-width="1.5"/>
                                <line x1="14" y1="22" x2="26" y2="22" stroke="#8b5cf6" stroke-width="1.5"/>
                                <line x1="15" y1="28" x2="25" y2="28" stroke="#8b5cf6" stroke-width="1.5"/>
                                <line x1="15" y1="34" x2="25" y2="34" stroke="#8b5cf6" stroke-width="1.5"/>
                            </g>
                            <path d="M 12,45 C 10,32 6,24 8,15 C 9,10 14,12 16,28 C 17,14 21,10 23,12 C 25,14 29,26 28,45 C 24,47 16,47 12,45 Z" x-show="getStatus(15)!=='implantation'" :fill="getColor(15).root" :stroke="getColor(15).rootStroke" stroke-width="1"/>
                            <path d="M 11,44 C 11,46 9,50 9,54 C 9,58 11,66 14,68 C 16,69 18,65 20,65 C 22,65 24,69 26,68 C 29,66 31,58 31,54 C 31,50 29,46 29,44 C 25,46 15,46 11,44 Z" :fill="getColor(15).crown" :stroke="getColor(15).stroke" :stroke-width="selectedId===15?'2':'1.2'"/>
                            <path d="M 15,48 C 15,58 25,58 25,48" fill="none" stroke="#e2e8f0" stroke-width="0.8" x-show="getStatus(15)!=='implantation'"/>
                            <path d="M 17,54 C 15,57 15,62 17,64 C 19,65 21,65 23,63 C 25,60 21,54 17,54 Z" fill="#f43f5e40" stroke="#f43f5e" stroke-width="1" x-show="getStatus(15)==='caries'"/>
                            <path d="M 12,48 L 16,56 L 24,56 L 28,48 Z" fill="#10b98135" stroke="#10b981" stroke-width="1" x-show="getStatus(15)==='surgery'"/>
                            <path d="M 11,45 C 16,47 24,47 29,45" fill="none" stroke="#f97316" stroke-width="3" stroke-linecap="round" x-show="getStatus(15)==='gingivitis'"/>
                            <path d="M 6,32 C 10,22 30,22 34,32 C 30,36 10,36 6,32 Z" fill="#3b82f610" stroke="#3b82f6" stroke-width="1.5" stroke-dasharray="1,1" x-show="getStatus(15)==='periodontitis'"/>
                            <circle cx="20" cy="12" r="6" fill="#64748b15" stroke="#64748b" stroke-width="1" x-show="getStatus(15)==='periostitis'"/>
                            <circle cx="20" cy="54" r="3.5" fill="#8b5cf6" stroke="white" stroke-width="0.8" x-show="getStatus(15)==='implantation'"/>
                            <circle cx="20" cy="80" r="2.5" fill="#2563eb" x-show="selectedId===15"/>
                        </svg>
                        <svg viewBox="-2 -2 44 89" style="width:34px;height:76px;display:block;" x-show="getStatus(15)==='removal'">
                            <path d="M 12,45 C 10,32 6,24 8,15 C 9,10 14,12 16,28 C 17,14 21,10 23,12 C 25,14 29,26 28,45 C 24,47 16,47 12,45 Z" fill="none" stroke="#cbd5e1" stroke-width="1" stroke-dasharray="2,2"/>
                            <path d="M 11,44 C 11,46 9,50 9,54 C 9,58 11,66 14,68 C 16,69 18,65 20,65 C 22,65 24,69 26,68 C 29,66 31,58 31,54 C 31,50 29,46 29,44 C 25,46 15,46 11,44 Z" fill="none" stroke="#cbd5e1" stroke-width="1" stroke-dasharray="2,2"/>
                            <line x1="14" y1="48" x2="26" y2="62" stroke="#ef4444" stroke-width="2" stroke-linecap="round"/>
                            <line x1="26" y1="48" x2="14" y2="62" stroke="#ef4444" stroke-width="2" stroke-linecap="round"/>
                        </svg>
                    </div>
                    <div @click="selectTooth(16)"
                         :class="selectedId===16?'tooth-selected':''"
                         :style="selectedId===16?'border:2px solid #2563eb;background:#eff6ff;border-radius:10px;':'border:1px solid #B4D3F2;background:#fff;border-radius:10px;'+(getStatus(16)==='removal'?'opacity:0.45;':'')"
                         style="flex:1;min-width:44px;max-width:52px;display:flex;flex-direction:column;align-items:center;padding:5px 2px;cursor:pointer;transition:all .2s;">
                        <span style="font-size:10px;font-weight:700;color:#345E9C;margin-bottom:2px;">16</span>
                        <svg viewBox="-2 -2 44 89" style="width:34px;height:76px;display:block;overflow:visible;" x-show="getStatus(16)!=='removal'">
                            <g x-show="getStatus(16)==='implantation'">
                                <line x1="10" y1="44" x2="30" y2="44" stroke="#8b5cf6" stroke-width="2" opacity="0.3"/>
                                <path d="M 16,42 L 16,18 C 16,14 18,12 20,12 C 22,12 24,14 24,18 L 24,42 Z" fill="#8b5cf610" stroke="#8b5cf6" stroke-width="1.5"/>
                                <line x1="14" y1="22" x2="26" y2="22" stroke="#8b5cf6" stroke-width="1.5"/>
                                <line x1="15" y1="28" x2="25" y2="28" stroke="#8b5cf6" stroke-width="1.5"/>
                                <line x1="15" y1="34" x2="25" y2="34" stroke="#8b5cf6" stroke-width="1.5"/>
                            </g>
                            <path d="M 12,45 C 10,32 6,24 8,15 C 9,10 14,12 16,28 C 17,14 21,10 23,12 C 25,14 29,26 28,45 C 24,47 16,47 12,45 Z" x-show="getStatus(16)!=='implantation'" :fill="getColor(16).root" :stroke="getColor(16).rootStroke" stroke-width="1"/>
                            <path d="M 11,44 C 11,46 9,50 9,54 C 9,58 11,66 14,68 C 16,69 18,65 20,65 C 22,65 24,69 26,68 C 29,66 31,58 31,54 C 31,50 29,46 29,44 C 25,46 15,46 11,44 Z" :fill="getColor(16).crown" :stroke="getColor(16).stroke" :stroke-width="selectedId===16?'2':'1.2'"/>
                            <path d="M 15,48 C 15,58 25,58 25,48" fill="none" stroke="#e2e8f0" stroke-width="0.8" x-show="getStatus(16)!=='implantation'"/>
                            <path d="M 17,54 C 15,57 15,62 17,64 C 19,65 21,65 23,63 C 25,60 21,54 17,54 Z" fill="#f43f5e40" stroke="#f43f5e" stroke-width="1" x-show="getStatus(16)==='caries'"/>
                            <path d="M 12,48 L 16,56 L 24,56 L 28,48 Z" fill="#10b98135" stroke="#10b981" stroke-width="1" x-show="getStatus(16)==='surgery'"/>
                            <path d="M 11,45 C 16,47 24,47 29,45" fill="none" stroke="#f97316" stroke-width="3" stroke-linecap="round" x-show="getStatus(16)==='gingivitis'"/>
                            <path d="M 6,32 C 10,22 30,22 34,32 C 30,36 10,36 6,32 Z" fill="#3b82f610" stroke="#3b82f6" stroke-width="1.5" stroke-dasharray="1,1" x-show="getStatus(16)==='periodontitis'"/>
                            <circle cx="20" cy="12" r="6" fill="#64748b15" stroke="#64748b" stroke-width="1" x-show="getStatus(16)==='periostitis'"/>
                            <circle cx="20" cy="54" r="3.5" fill="#8b5cf6" stroke="white" stroke-width="0.8" x-show="getStatus(16)==='implantation'"/>
                            <circle cx="20" cy="80" r="2.5" fill="#2563eb" x-show="selectedId===16"/>
                        </svg>
                        <svg viewBox="-2 -2 44 89" style="width:34px;height:76px;display:block;" x-show="getStatus(16)==='removal'">
                            <path d="M 12,45 C 10,32 6,24 8,15 C 9,10 14,12 16,28 C 17,14 21,10 23,12 C 25,14 29,26 28,45 C 24,47 16,47 12,45 Z" fill="none" stroke="#cbd5e1" stroke-width="1" stroke-dasharray="2,2"/>
                            <path d="M 11,44 C 11,46 9,50 9,54 C 9,58 11,66 14,68 C 16,69 18,65 20,65 C 22,65 24,69 26,68 C 29,66 31,58 31,54 C 31,50 29,46 29,44 C 25,46 15,46 11,44 Z" fill="none" stroke="#cbd5e1" stroke-width="1" stroke-dasharray="2,2"/>
                            <line x1="14" y1="48" x2="26" y2="62" stroke="#ef4444" stroke-width="2" stroke-linecap="round"/>
                            <line x1="26" y1="48" x2="14" y2="62" stroke="#ef4444" stroke-width="2" stroke-linecap="round"/>
                        </svg>
                    </div>
                </div>
            </div>

            {-- خط الإطباق --}
            <div style="position:relative;display:flex;align-items:center;justify-content:center;margin:8px 0;">
                <div style="position:absolute;width:100%;border-top:1px dashed #B4D3F2;"></div>
                <span style="position:relative;background:#ffffff;padding:0 10px;font-size:9px;font-weight:700;color:#5C95D1;letter-spacing:.5px;">خط الإطباق المركزي — OCCLUSAL LINE</span>
            </div>

            {{-- === MANDIBLE === --}}
            <div>
                <div class="jaw-scroll-container" style="background:#E6F0FA;border:1px solid #D2E4F5;border-radius:10px;margin-bottom:5px;">
                    <div @click="selectTooth(32)"
                         :class="selectedId===32?'tooth-selected':''"
                         :style="selectedId===32?'border:2px solid #2563eb;background:#eff6ff;border-radius:10px;':'border:1px solid #B4D3F2;background:#fff;border-radius:10px;'+(getStatus(32)==='removal'?'opacity:0.45;':'')"
                         style="flex:1;min-width:44px;max-width:52px;display:flex;flex-direction:column;align-items:center;padding:5px 2px;cursor:pointer;transition:all .2s;">
                        <svg viewBox="-2 -2 44 89" style="width:34px;height:76px;display:block;overflow:visible;" x-show="getStatus(32)!=='removal'">
                            <g x-show="getStatus(32)==='implantation'">
                                <line x1="10" y1="36" x2="30" y2="36" stroke="#8b5cf6" stroke-width="2" opacity="0.3"/>
                                <path d="M 16,38 L 16,62 C 16,66 18,68 20,68 C 22,68 24,66 24,62 L 24,38 Z" fill="#8b5cf610" stroke="#8b5cf6" stroke-width="1.5"/>
                                <line x1="14" y1="58" x2="26" y2="58" stroke="#8b5cf6" stroke-width="1.5"/>
                                <line x1="15" y1="52" x2="25" y2="52" stroke="#8b5cf6" stroke-width="1.5"/>
                                <line x1="15" y1="46" x2="25" y2="46" stroke="#8b5cf6" stroke-width="1.5"/>
                            </g>
                            <path d="M 12,35 C 10,48 7,56 9,68 C 10,72 14,70 16,56 C 17,68 21,72 23,68 C 25,64 29,48 28,35 C 24,33 16,33 12,35 Z" x-show="getStatus(32)!=='implantation'" :fill="getColor(32).root" :stroke="getColor(32).rootStroke" stroke-width="1"/>
                            <path d="M 11,36 C 11,34 9,30 9,26 C 9,22 11,14 14,12 C 16,11 18,15 20,15 C 22,15 24,11 26,12 C 29,14 31,22 31,26 C 31,30 29,34 29,36 C 25,34 15,34 11,36 Z" :fill="getColor(32).crown" :stroke="getColor(32).stroke" :stroke-width="selectedId===32?'2':'1.2'"/>
                            <path d="M 15,32 C 15,22 25,22 25,32" fill="none" stroke="#e2e8f0" stroke-width="0.8" x-show="getStatus(32)!=='implantation'"/>
                            <path d="M 17,26 C 15,23 15,18 17,16 C 19,15 21,15 23,17 C 25,20 21,26 17,26 Z" fill="#f43f5e40" stroke="#f43f5e" stroke-width="1" x-show="getStatus(32)==='caries'"/>
                            <path d="M 12,32 L 16,24 L 24,24 L 28,32 Z" fill="#10b98135" stroke="#10b981" stroke-width="1" x-show="getStatus(32)==='surgery'"/>
                            <path d="M 11,35 C 16,33 24,33 29,35" fill="none" stroke="#f97316" stroke-width="3" stroke-linecap="round" x-show="getStatus(32)==='gingivitis'"/>
                            <path d="M 6,48 C 10,44 30,44 34,48 C 30,56 10,56 6,48 Z" fill="#3b82f610" stroke="#3b82f6" stroke-width="1.5" stroke-dasharray="1,1" x-show="getStatus(32)==='periodontitis'"/>
                            <circle cx="20" cy="68" r="6" fill="#64748b15" stroke="#64748b" stroke-width="1" x-show="getStatus(32)==='periostitis'"/>
                            <circle cx="20" cy="26" r="3.5" fill="#8b5cf6" stroke="white" stroke-width="0.8" x-show="getStatus(32)==='implantation'"/>
                            <circle cx="20" cy="5" r="2.5" fill="#2563eb" x-show="selectedId===32"/>
                        </svg>
                        <svg viewBox="-2 -2 44 89" style="width:34px;height:76px;display:block;" x-show="getStatus(32)==='removal'">
                            <path d="M 12,35 C 10,48 7,56 9,68 C 10,72 14,70 16,56 C 17,68 21,72 23,68 C 25,64 29,48 28,35 C 24,33 16,33 12,35 Z" fill="none" stroke="#cbd5e1" stroke-width="1" stroke-dasharray="2,2"/>
                            <path d="M 11,36 C 11,34 9,30 9,26 C 9,22 11,14 14,12 C 16,11 18,15 20,15 C 22,15 24,11 26,12 C 29,14 31,22 31,26 C 31,30 29,34 29,36 C 25,34 15,34 11,36 Z" fill="none" stroke="#cbd5e1" stroke-width="1" stroke-dasharray="2,2"/>
                            <line x1="14" y1="22" x2="26" y2="36" stroke="#ef4444" stroke-width="2" stroke-linecap="round"/>
                            <line x1="26" y1="22" x2="14" y2="36" stroke="#ef4444" stroke-width="2" stroke-linecap="round"/>
                        </svg>
                        <span style="font-size:10px;font-weight:700;color:#345E9C;margin-top:2px;">32</span>
                    </div>
                    <div @click="selectTooth(31)"
                         :class="selectedId===31?'tooth-selected':''"
                         :style="selectedId===31?'border:2px solid #2563eb;background:#eff6ff;border-radius:10px;':'border:1px solid #B4D3F2;background:#fff;border-radius:10px;'+(getStatus(31)==='removal'?'opacity:0.45;':'')"
                         style="flex:1;min-width:44px;max-width:52px;display:flex;flex-direction:column;align-items:center;padding:5px 2px;cursor:pointer;transition:all .2s;">
                        <svg viewBox="-2 -2 44 89" style="width:34px;height:76px;display:block;overflow:visible;" x-show="getStatus(31)!=='removal'">
                            <g x-show="getStatus(31)==='implantation'">
                                <line x1="10" y1="36" x2="30" y2="36" stroke="#8b5cf6" stroke-width="2" opacity="0.3"/>
                                <path d="M 16,38 L 16,62 C 16,66 18,68 20,68 C 22,68 24,66 24,62 L 24,38 Z" fill="#8b5cf610" stroke="#8b5cf6" stroke-width="1.5"/>
                                <line x1="14" y1="58" x2="26" y2="58" stroke="#8b5cf6" stroke-width="1.5"/>
                                <line x1="15" y1="52" x2="25" y2="52" stroke="#8b5cf6" stroke-width="1.5"/>
                                <line x1="15" y1="46" x2="25" y2="46" stroke="#8b5cf6" stroke-width="1.5"/>
                            </g>
                            <path d="M 12,35 C 10,48 7,56 9,68 C 10,72 14,70 16,56 C 17,68 21,72 23,68 C 25,64 29,48 28,35 C 24,33 16,33 12,35 Z" x-show="getStatus(31)!=='implantation'" :fill="getColor(31).root" :stroke="getColor(31).rootStroke" stroke-width="1"/>
                            <path d="M 11,36 C 11,34 9,30 9,26 C 9,22 11,14 14,12 C 16,11 18,15 20,15 C 22,15 24,11 26,12 C 29,14 31,22 31,26 C 31,30 29,34 29,36 C 25,34 15,34 11,36 Z" :fill="getColor(31).crown" :stroke="getColor(31).stroke" :stroke-width="selectedId===31?'2':'1.2'"/>
                            <path d="M 15,32 C 15,22 25,22 25,32" fill="none" stroke="#e2e8f0" stroke-width="0.8" x-show="getStatus(31)!=='implantation'"/>
                            <path d="M 17,26 C 15,23 15,18 17,16 C 19,15 21,15 23,17 C 25,20 21,26 17,26 Z" fill="#f43f5e40" stroke="#f43f5e" stroke-width="1" x-show="getStatus(31)==='caries'"/>
                            <path d="M 12,32 L 16,24 L 24,24 L 28,32 Z" fill="#10b98135" stroke="#10b981" stroke-width="1" x-show="getStatus(31)==='surgery'"/>
                            <path d="M 11,35 C 16,33 24,33 29,35" fill="none" stroke="#f97316" stroke-width="3" stroke-linecap="round" x-show="getStatus(31)==='gingivitis'"/>
                            <path d="M 6,48 C 10,44 30,44 34,48 C 30,56 10,56 6,48 Z" fill="#3b82f610" stroke="#3b82f6" stroke-width="1.5" stroke-dasharray="1,1" x-show="getStatus(31)==='periodontitis'"/>
                            <circle cx="20" cy="68" r="6" fill="#64748b15" stroke="#64748b" stroke-width="1" x-show="getStatus(31)==='periostitis'"/>
                            <circle cx="20" cy="26" r="3.5" fill="#8b5cf6" stroke="white" stroke-width="0.8" x-show="getStatus(31)==='implantation'"/>
                            <circle cx="20" cy="5" r="2.5" fill="#2563eb" x-show="selectedId===31"/>
                        </svg>
                        <svg viewBox="-2 -2 44 89" style="width:34px;height:76px;display:block;" x-show="getStatus(31)==='removal'">
                            <path d="M 12,35 C 10,48 7,56 9,68 C 10,72 14,70 16,56 C 17,68 21,72 23,68 C 25,64 29,48 28,35 C 24,33 16,33 12,35 Z" fill="none" stroke="#cbd5e1" stroke-width="1" stroke-dasharray="2,2"/>
                            <path d="M 11,36 C 11,34 9,30 9,26 C 9,22 11,14 14,12 C 16,11 18,15 20,15 C 22,15 24,11 26,12 C 29,14 31,22 31,26 C 31,30 29,34 29,36 C 25,34 15,34 11,36 Z" fill="none" stroke="#cbd5e1" stroke-width="1" stroke-dasharray="2,2"/>
                            <line x1="14" y1="22" x2="26" y2="36" stroke="#ef4444" stroke-width="2" stroke-linecap="round"/>
                            <line x1="26" y1="22" x2="14" y2="36" stroke="#ef4444" stroke-width="2" stroke-linecap="round"/>
                        </svg>
                        <span style="font-size:10px;font-weight:700;color:#345E9C;margin-top:2px;">31</span>
                    </div>
                    <div @click="selectTooth(30)"
                         :class="selectedId===30?'tooth-selected':''"
                         :style="selectedId===30?'border:2px solid #2563eb;background:#eff6ff;border-radius:10px;':'border:1px solid #B4D3F2;background:#fff;border-radius:10px;'+(getStatus(30)==='removal'?'opacity:0.45;':'')"
                         style="flex:1;min-width:44px;max-width:52px;display:flex;flex-direction:column;align-items:center;padding:5px 2px;cursor:pointer;transition:all .2s;">
                        <svg viewBox="-2 -2 44 89" style="width:34px;height:76px;display:block;overflow:visible;" x-show="getStatus(30)!=='removal'">
                            <g x-show="getStatus(30)==='implantation'">
                                <line x1="10" y1="36" x2="30" y2="36" stroke="#8b5cf6" stroke-width="2" opacity="0.3"/>
                                <path d="M 16,38 L 16,62 C 16,66 18,68 20,68 C 22,68 24,66 24,62 L 24,38 Z" fill="#8b5cf610" stroke="#8b5cf6" stroke-width="1.5"/>
                                <line x1="14" y1="58" x2="26" y2="58" stroke="#8b5cf6" stroke-width="1.5"/>
                                <line x1="15" y1="52" x2="25" y2="52" stroke="#8b5cf6" stroke-width="1.5"/>
                                <line x1="15" y1="46" x2="25" y2="46" stroke="#8b5cf6" stroke-width="1.5"/>
                            </g>
                            <path d="M 12,35 C 10,48 7,56 9,68 C 10,72 14,70 16,56 C 17,68 21,72 23,68 C 25,64 29,48 28,35 C 24,33 16,33 12,35 Z" x-show="getStatus(30)!=='implantation'" :fill="getColor(30).root" :stroke="getColor(30).rootStroke" stroke-width="1"/>
                            <path d="M 11,36 C 11,34 9,30 9,26 C 9,22 11,14 14,12 C 16,11 18,15 20,15 C 22,15 24,11 26,12 C 29,14 31,22 31,26 C 31,30 29,34 29,36 C 25,34 15,34 11,36 Z" :fill="getColor(30).crown" :stroke="getColor(30).stroke" :stroke-width="selectedId===30?'2':'1.2'"/>
                            <path d="M 15,32 C 15,22 25,22 25,32" fill="none" stroke="#e2e8f0" stroke-width="0.8" x-show="getStatus(30)!=='implantation'"/>
                            <path d="M 17,26 C 15,23 15,18 17,16 C 19,15 21,15 23,17 C 25,20 21,26 17,26 Z" fill="#f43f5e40" stroke="#f43f5e" stroke-width="1" x-show="getStatus(30)==='caries'"/>
                            <path d="M 12,32 L 16,24 L 24,24 L 28,32 Z" fill="#10b98135" stroke="#10b981" stroke-width="1" x-show="getStatus(30)==='surgery'"/>
                            <path d="M 11,35 C 16,33 24,33 29,35" fill="none" stroke="#f97316" stroke-width="3" stroke-linecap="round" x-show="getStatus(30)==='gingivitis'"/>
                            <path d="M 6,48 C 10,44 30,44 34,48 C 30,56 10,56 6,48 Z" fill="#3b82f610" stroke="#3b82f6" stroke-width="1.5" stroke-dasharray="1,1" x-show="getStatus(30)==='periodontitis'"/>
                            <circle cx="20" cy="68" r="6" fill="#64748b15" stroke="#64748b" stroke-width="1" x-show="getStatus(30)==='periostitis'"/>
                            <circle cx="20" cy="26" r="3.5" fill="#8b5cf6" stroke="white" stroke-width="0.8" x-show="getStatus(30)==='implantation'"/>
                            <circle cx="20" cy="5" r="2.5" fill="#2563eb" x-show="selectedId===30"/>
                        </svg>
                        <svg viewBox="-2 -2 44 89" style="width:34px;height:76px;display:block;" x-show="getStatus(30)==='removal'">
                            <path d="M 12,35 C 10,48 7,56 9,68 C 10,72 14,70 16,56 C 17,68 21,72 23,68 C 25,64 29,48 28,35 C 24,33 16,33 12,35 Z" fill="none" stroke="#cbd5e1" stroke-width="1" stroke-dasharray="2,2"/>
                            <path d="M 11,36 C 11,34 9,30 9,26 C 9,22 11,14 14,12 C 16,11 18,15 20,15 C 22,15 24,11 26,12 C 29,14 31,22 31,26 C 31,30 29,34 29,36 C 25,34 15,34 11,36 Z" fill="none" stroke="#cbd5e1" stroke-width="1" stroke-dasharray="2,2"/>
                            <line x1="14" y1="22" x2="26" y2="36" stroke="#ef4444" stroke-width="2" stroke-linecap="round"/>
                            <line x1="26" y1="22" x2="14" y2="36" stroke="#ef4444" stroke-width="2" stroke-linecap="round"/>
                        </svg>
                        <span style="font-size:10px;font-weight:700;color:#345E9C;margin-top:2px;">30</span>
                    </div>
                    <div @click="selectTooth(29)"
                         :class="selectedId===29?'tooth-selected':''"
                         :style="selectedId===29?'border:2px solid #2563eb;background:#eff6ff;border-radius:10px;':'border:1px solid #B4D3F2;background:#fff;border-radius:10px;'+(getStatus(29)==='removal'?'opacity:0.45;':'')"
                         style="flex:1;min-width:44px;max-width:52px;display:flex;flex-direction:column;align-items:center;padding:5px 2px;cursor:pointer;transition:all .2s;">
                        <svg viewBox="-2 -2 44 89" style="width:34px;height:76px;display:block;overflow:visible;" x-show="getStatus(29)!=='removal'">
                            <g x-show="getStatus(29)==='implantation'">
                                <line x1="10" y1="36" x2="30" y2="36" stroke="#8b5cf6" stroke-width="2" opacity="0.3"/>
                                <path d="M 16,38 L 16,62 C 16,66 18,68 20,68 C 22,68 24,66 24,62 L 24,38 Z" fill="#8b5cf610" stroke="#8b5cf6" stroke-width="1.5"/>
                                <line x1="14" y1="58" x2="26" y2="58" stroke="#8b5cf6" stroke-width="1.5"/>
                                <line x1="15" y1="52" x2="25" y2="52" stroke="#8b5cf6" stroke-width="1.5"/>
                                <line x1="15" y1="46" x2="25" y2="46" stroke="#8b5cf6" stroke-width="1.5"/>
                            </g>
                            <path d="M 13,35 C 12,45 15,62 20,68 C 25,62 28,45 27,35 Z" x-show="getStatus(29)!=='implantation'" :fill="getColor(29).root" :stroke="getColor(29).rootStroke" stroke-width="1"/>
                            <path d="M 12,36 C 12,34 11,30 11,27 C 11,23 14,15 17,14 C 18,14 19,16 20,16 C 21,16 22,14 23,14 C 26,15 29,23 29,27 C 29,30 28,34 28,36 Z" :fill="getColor(29).crown" :stroke="getColor(29).stroke" :stroke-width="selectedId===29?'2':'1.2'"/>
                            <path d="M 15,32 C 15,22 25,22 25,32" fill="none" stroke="#e2e8f0" stroke-width="0.8" x-show="getStatus(29)!=='implantation'"/>
                            <path d="M 17,26 C 15,23 15,18 17,16 C 19,15 21,15 23,17 C 25,20 21,26 17,26 Z" fill="#f43f5e40" stroke="#f43f5e" stroke-width="1" x-show="getStatus(29)==='caries'"/>
                            <path d="M 12,32 L 16,24 L 24,24 L 28,32 Z" fill="#10b98135" stroke="#10b981" stroke-width="1" x-show="getStatus(29)==='surgery'"/>
                            <path d="M 11,35 C 16,33 24,33 29,35" fill="none" stroke="#f97316" stroke-width="3" stroke-linecap="round" x-show="getStatus(29)==='gingivitis'"/>
                            <path d="M 6,48 C 10,44 30,44 34,48 C 30,56 10,56 6,48 Z" fill="#3b82f610" stroke="#3b82f6" stroke-width="1.5" stroke-dasharray="1,1" x-show="getStatus(29)==='periodontitis'"/>
                            <circle cx="20" cy="68" r="6" fill="#64748b15" stroke="#64748b" stroke-width="1" x-show="getStatus(29)==='periostitis'"/>
                            <circle cx="20" cy="26" r="3.5" fill="#8b5cf6" stroke="white" stroke-width="0.8" x-show="getStatus(29)==='implantation'"/>
                            <circle cx="20" cy="5" r="2.5" fill="#2563eb" x-show="selectedId===29"/>
                        </svg>
                        <svg viewBox="-2 -2 44 89" style="width:34px;height:76px;display:block;" x-show="getStatus(29)==='removal'">
                            <path d="M 13,35 C 12,45 15,62 20,68 C 25,62 28,45 27,35 Z" fill="none" stroke="#cbd5e1" stroke-width="1" stroke-dasharray="2,2"/>
                            <path d="M 12,36 C 12,34 11,30 11,27 C 11,23 14,15 17,14 C 18,14 19,16 20,16 C 21,16 22,14 23,14 C 26,15 29,23 29,27 C 29,30 28,34 28,36 Z" fill="none" stroke="#cbd5e1" stroke-width="1" stroke-dasharray="2,2"/>
                            <line x1="14" y1="22" x2="26" y2="36" stroke="#ef4444" stroke-width="2" stroke-linecap="round"/>
                            <line x1="26" y1="22" x2="14" y2="36" stroke="#ef4444" stroke-width="2" stroke-linecap="round"/>
                        </svg>
                        <span style="font-size:10px;font-weight:700;color:#345E9C;margin-top:2px;">29</span>
                    </div>
                    <div @click="selectTooth(28)"
                         :class="selectedId===28?'tooth-selected':''"
                         :style="selectedId===28?'border:2px solid #2563eb;background:#eff6ff;border-radius:10px;':'border:1px solid #B4D3F2;background:#fff;border-radius:10px;'+(getStatus(28)==='removal'?'opacity:0.45;':'')"
                         style="flex:1;min-width:44px;max-width:52px;display:flex;flex-direction:column;align-items:center;padding:5px 2px;cursor:pointer;transition:all .2s;">
                        <svg viewBox="-2 -2 44 89" style="width:34px;height:76px;display:block;overflow:visible;" x-show="getStatus(28)!=='removal'">
                            <g x-show="getStatus(28)==='implantation'">
                                <line x1="10" y1="36" x2="30" y2="36" stroke="#8b5cf6" stroke-width="2" opacity="0.3"/>
                                <path d="M 16,38 L 16,62 C 16,66 18,68 20,68 C 22,68 24,66 24,62 L 24,38 Z" fill="#8b5cf610" stroke="#8b5cf6" stroke-width="1.5"/>
                                <line x1="14" y1="58" x2="26" y2="58" stroke="#8b5cf6" stroke-width="1.5"/>
                                <line x1="15" y1="52" x2="25" y2="52" stroke="#8b5cf6" stroke-width="1.5"/>
                                <line x1="15" y1="46" x2="25" y2="46" stroke="#8b5cf6" stroke-width="1.5"/>
                            </g>
                            <path d="M 13,35 C 12,45 15,62 20,68 C 25,62 28,45 27,35 Z" x-show="getStatus(28)!=='implantation'" :fill="getColor(28).root" :stroke="getColor(28).rootStroke" stroke-width="1"/>
                            <path d="M 12,36 C 12,34 11,30 11,27 C 11,23 14,15 17,14 C 18,14 19,16 20,16 C 21,16 22,14 23,14 C 26,15 29,23 29,27 C 29,30 28,34 28,36 Z" :fill="getColor(28).crown" :stroke="getColor(28).stroke" :stroke-width="selectedId===28?'2':'1.2'"/>
                            <path d="M 15,32 C 15,22 25,22 25,32" fill="none" stroke="#e2e8f0" stroke-width="0.8" x-show="getStatus(28)!=='implantation'"/>
                            <path d="M 17,26 C 15,23 15,18 17,16 C 19,15 21,15 23,17 C 25,20 21,26 17,26 Z" fill="#f43f5e40" stroke="#f43f5e" stroke-width="1" x-show="getStatus(28)==='caries'"/>
                            <path d="M 12,32 L 16,24 L 24,24 L 28,32 Z" fill="#10b98135" stroke="#10b981" stroke-width="1" x-show="getStatus(28)==='surgery'"/>
                            <path d="M 11,35 C 16,33 24,33 29,35" fill="none" stroke="#f97316" stroke-width="3" stroke-linecap="round" x-show="getStatus(28)==='gingivitis'"/>
                            <path d="M 6,48 C 10,44 30,44 34,48 C 30,56 10,56 6,48 Z" fill="#3b82f610" stroke="#3b82f6" stroke-width="1.5" stroke-dasharray="1,1" x-show="getStatus(28)==='periodontitis'"/>
                            <circle cx="20" cy="68" r="6" fill="#64748b15" stroke="#64748b" stroke-width="1" x-show="getStatus(28)==='periostitis'"/>
                            <circle cx="20" cy="26" r="3.5" fill="#8b5cf6" stroke="white" stroke-width="0.8" x-show="getStatus(28)==='implantation'"/>
                            <circle cx="20" cy="5" r="2.5" fill="#2563eb" x-show="selectedId===28"/>
                        </svg>
                        <svg viewBox="-2 -2 44 89" style="width:34px;height:76px;display:block;" x-show="getStatus(28)==='removal'">
                            <path d="M 13,35 C 12,45 15,62 20,68 C 25,62 28,45 27,35 Z" fill="none" stroke="#cbd5e1" stroke-width="1" stroke-dasharray="2,2"/>
                            <path d="M 12,36 C 12,34 11,30 11,27 C 11,23 14,15 17,14 C 18,14 19,16 20,16 C 21,16 22,14 23,14 C 26,15 29,23 29,27 C 29,30 28,34 28,36 Z" fill="none" stroke="#cbd5e1" stroke-width="1" stroke-dasharray="2,2"/>
                            <line x1="14" y1="22" x2="26" y2="36" stroke="#ef4444" stroke-width="2" stroke-linecap="round"/>
                            <line x1="26" y1="22" x2="14" y2="36" stroke="#ef4444" stroke-width="2" stroke-linecap="round"/>
                        </svg>
                        <span style="font-size:10px;font-weight:700;color:#345E9C;margin-top:2px;">28</span>
                    </div>
                    <div @click="selectTooth(27)"
                         :class="selectedId===27?'tooth-selected':''"
                         :style="selectedId===27?'border:2px solid #2563eb;background:#eff6ff;border-radius:10px;':'border:1px solid #B4D3F2;background:#fff;border-radius:10px;'+(getStatus(27)==='removal'?'opacity:0.45;':'')"
                         style="flex:1;min-width:44px;max-width:52px;display:flex;flex-direction:column;align-items:center;padding:5px 2px;cursor:pointer;transition:all .2s;">
                        <svg viewBox="-2 -2 44 89" style="width:34px;height:76px;display:block;overflow:visible;" x-show="getStatus(27)!=='removal'">
                            <g x-show="getStatus(27)==='implantation'">
                                <line x1="10" y1="36" x2="30" y2="36" stroke="#8b5cf6" stroke-width="2" opacity="0.3"/>
                                <path d="M 16,38 L 16,62 C 16,66 18,68 20,68 C 22,68 24,66 24,62 L 24,38 Z" fill="#8b5cf610" stroke="#8b5cf6" stroke-width="1.5"/>
                                <line x1="14" y1="58" x2="26" y2="58" stroke="#8b5cf6" stroke-width="1.5"/>
                                <line x1="15" y1="52" x2="25" y2="52" stroke="#8b5cf6" stroke-width="1.5"/>
                                <line x1="15" y1="46" x2="25" y2="46" stroke="#8b5cf6" stroke-width="1.5"/>
                            </g>
                            <path d="M 14,35 C 13,48 17,68 20,76 C 23,68 27,48 26,35 Z" x-show="getStatus(27)!=='implantation'" :fill="getColor(27).root" :stroke="getColor(27).rootStroke" stroke-width="1"/>
                            <path d="M 13,36 C 13,33 12,28 14,22 C 15,19 17,15 20,13 C 23,15 25,19 26,22 C 28,28 27,33 27,36 Z" :fill="getColor(27).crown" :stroke="getColor(27).stroke" :stroke-width="selectedId===27?'2':'1.2'"/>
                            <path d="M 15,32 C 15,22 25,22 25,32" fill="none" stroke="#e2e8f0" stroke-width="0.8" x-show="getStatus(27)!=='implantation'"/>
                            <path d="M 17,26 C 15,23 15,18 17,16 C 19,15 21,15 23,17 C 25,20 21,26 17,26 Z" fill="#f43f5e40" stroke="#f43f5e" stroke-width="1" x-show="getStatus(27)==='caries'"/>
                            <path d="M 12,32 L 16,24 L 24,24 L 28,32 Z" fill="#10b98135" stroke="#10b981" stroke-width="1" x-show="getStatus(27)==='surgery'"/>
                            <path d="M 11,35 C 16,33 24,33 29,35" fill="none" stroke="#f97316" stroke-width="3" stroke-linecap="round" x-show="getStatus(27)==='gingivitis'"/>
                            <path d="M 6,48 C 10,44 30,44 34,48 C 30,56 10,56 6,48 Z" fill="#3b82f610" stroke="#3b82f6" stroke-width="1.5" stroke-dasharray="1,1" x-show="getStatus(27)==='periodontitis'"/>
                            <circle cx="20" cy="68" r="6" fill="#64748b15" stroke="#64748b" stroke-width="1" x-show="getStatus(27)==='periostitis'"/>
                            <circle cx="20" cy="26" r="3.5" fill="#8b5cf6" stroke="white" stroke-width="0.8" x-show="getStatus(27)==='implantation'"/>
                            <circle cx="20" cy="5" r="2.5" fill="#2563eb" x-show="selectedId===27"/>
                        </svg>
                        <svg viewBox="-2 -2 44 89" style="width:34px;height:76px;display:block;" x-show="getStatus(27)==='removal'">
                            <path d="M 14,35 C 13,48 17,68 20,76 C 23,68 27,48 26,35 Z" fill="none" stroke="#cbd5e1" stroke-width="1" stroke-dasharray="2,2"/>
                            <path d="M 13,36 C 13,33 12,28 14,22 C 15,19 17,15 20,13 C 23,15 25,19 26,22 C 28,28 27,33 27,36 Z" fill="none" stroke="#cbd5e1" stroke-width="1" stroke-dasharray="2,2"/>
                            <line x1="14" y1="22" x2="26" y2="36" stroke="#ef4444" stroke-width="2" stroke-linecap="round"/>
                            <line x1="26" y1="22" x2="14" y2="36" stroke="#ef4444" stroke-width="2" stroke-linecap="round"/>
                        </svg>
                        <span style="font-size:10px;font-weight:700;color:#345E9C;margin-top:2px;">27</span>
                    </div>
                    <div @click="selectTooth(26)"
                         :class="selectedId===26?'tooth-selected':''"
                         :style="selectedId===26?'border:2px solid #2563eb;background:#eff6ff;border-radius:10px;':'border:1px solid #B4D3F2;background:#fff;border-radius:10px;'+(getStatus(26)==='removal'?'opacity:0.45;':'')"
                         style="flex:1;min-width:44px;max-width:52px;display:flex;flex-direction:column;align-items:center;padding:5px 2px;cursor:pointer;transition:all .2s;">
                        <svg viewBox="-2 -2 44 89" style="width:34px;height:76px;display:block;overflow:visible;" x-show="getStatus(26)!=='removal'">
                            <g x-show="getStatus(26)==='implantation'">
                                <line x1="10" y1="36" x2="30" y2="36" stroke="#8b5cf6" stroke-width="2" opacity="0.3"/>
                                <path d="M 16,38 L 16,62 C 16,66 18,68 20,68 C 22,68 24,66 24,62 L 24,38 Z" fill="#8b5cf610" stroke="#8b5cf6" stroke-width="1.5"/>
                                <line x1="14" y1="58" x2="26" y2="58" stroke="#8b5cf6" stroke-width="1.5"/>
                                <line x1="15" y1="52" x2="25" y2="52" stroke="#8b5cf6" stroke-width="1.5"/>
                                <line x1="15" y1="46" x2="25" y2="46" stroke="#8b5cf6" stroke-width="1.5"/>
                            </g>
                            <path d="M 15,35 C 14,45 17,58 20,66 C 23,58 26,45 25,35 Z" x-show="getStatus(26)!=='implantation'" :fill="getColor(26).root" :stroke="getColor(26).rootStroke" stroke-width="1"/>
                            <path d="M 13,36 C 13,33 12,28 13,22 C 14,18 17,16 20,16 C 23,16 26,18 27,22 C 28,28 27,33 27,36 Z" :fill="getColor(26).crown" :stroke="getColor(26).stroke" :stroke-width="selectedId===26?'2':'1.2'"/>
                            <path d="M 15,32 C 15,22 25,22 25,32" fill="none" stroke="#e2e8f0" stroke-width="0.8" x-show="getStatus(26)!=='implantation'"/>
                            <path d="M 17,26 C 15,23 15,18 17,16 C 19,15 21,15 23,17 C 25,20 21,26 17,26 Z" fill="#f43f5e40" stroke="#f43f5e" stroke-width="1" x-show="getStatus(26)==='caries'"/>
                            <path d="M 12,32 L 16,24 L 24,24 L 28,32 Z" fill="#10b98135" stroke="#10b981" stroke-width="1" x-show="getStatus(26)==='surgery'"/>
                            <path d="M 11,35 C 16,33 24,33 29,35" fill="none" stroke="#f97316" stroke-width="3" stroke-linecap="round" x-show="getStatus(26)==='gingivitis'"/>
                            <path d="M 6,48 C 10,44 30,44 34,48 C 30,56 10,56 6,48 Z" fill="#3b82f610" stroke="#3b82f6" stroke-width="1.5" stroke-dasharray="1,1" x-show="getStatus(26)==='periodontitis'"/>
                            <circle cx="20" cy="68" r="6" fill="#64748b15" stroke="#64748b" stroke-width="1" x-show="getStatus(26)==='periostitis'"/>
                            <circle cx="20" cy="26" r="3.5" fill="#8b5cf6" stroke="white" stroke-width="0.8" x-show="getStatus(26)==='implantation'"/>
                            <circle cx="20" cy="5" r="2.5" fill="#2563eb" x-show="selectedId===26"/>
                        </svg>
                        <svg viewBox="-2 -2 44 89" style="width:34px;height:76px;display:block;" x-show="getStatus(26)==='removal'">
                            <path d="M 15,35 C 14,45 17,58 20,66 C 23,58 26,45 25,35 Z" fill="none" stroke="#cbd5e1" stroke-width="1" stroke-dasharray="2,2"/>
                            <path d="M 13,36 C 13,33 12,28 13,22 C 14,18 17,16 20,16 C 23,16 26,18 27,22 C 28,28 27,33 27,36 Z" fill="none" stroke="#cbd5e1" stroke-width="1" stroke-dasharray="2,2"/>
                            <line x1="14" y1="22" x2="26" y2="36" stroke="#ef4444" stroke-width="2" stroke-linecap="round"/>
                            <line x1="26" y1="22" x2="14" y2="36" stroke="#ef4444" stroke-width="2" stroke-linecap="round"/>
                        </svg>
                        <span style="font-size:10px;font-weight:700;color:#345E9C;margin-top:2px;">26</span>
                    </div>
                    <div @click="selectTooth(25)"
                         :class="selectedId===25?'tooth-selected':''"
                         :style="selectedId===25?'border:2px solid #2563eb;background:#eff6ff;border-radius:10px;':'border:1px solid #B4D3F2;background:#fff;border-radius:10px;'+(getStatus(25)==='removal'?'opacity:0.45;':'')"
                         style="flex:1;min-width:44px;max-width:52px;display:flex;flex-direction:column;align-items:center;padding:5px 2px;cursor:pointer;transition:all .2s;">
                        <svg viewBox="-2 -2 44 89" style="width:34px;height:76px;display:block;overflow:visible;" x-show="getStatus(25)!=='removal'">
                            <g x-show="getStatus(25)==='implantation'">
                                <line x1="10" y1="36" x2="30" y2="36" stroke="#8b5cf6" stroke-width="2" opacity="0.3"/>
                                <path d="M 16,38 L 16,62 C 16,66 18,68 20,68 C 22,68 24,66 24,62 L 24,38 Z" fill="#8b5cf610" stroke="#8b5cf6" stroke-width="1.5"/>
                                <line x1="14" y1="58" x2="26" y2="58" stroke="#8b5cf6" stroke-width="1.5"/>
                                <line x1="15" y1="52" x2="25" y2="52" stroke="#8b5cf6" stroke-width="1.5"/>
                                <line x1="15" y1="46" x2="25" y2="46" stroke="#8b5cf6" stroke-width="1.5"/>
                            </g>
                            <path d="M 15,35 C 14,45 17,58 20,66 C 23,58 26,45 25,35 Z" x-show="getStatus(25)!=='implantation'" :fill="getColor(25).root" :stroke="getColor(25).rootStroke" stroke-width="1"/>
                            <path d="M 13,36 C 13,33 12,28 13,22 C 14,18 17,16 20,16 C 23,16 26,18 27,22 C 28,28 27,33 27,36 Z" :fill="getColor(25).crown" :stroke="getColor(25).stroke" :stroke-width="selectedId===25?'2':'1.2'"/>
                            <path d="M 15,32 C 15,22 25,22 25,32" fill="none" stroke="#e2e8f0" stroke-width="0.8" x-show="getStatus(25)!=='implantation'"/>
                            <path d="M 17,26 C 15,23 15,18 17,16 C 19,15 21,15 23,17 C 25,20 21,26 17,26 Z" fill="#f43f5e40" stroke="#f43f5e" stroke-width="1" x-show="getStatus(25)==='caries'"/>
                            <path d="M 12,32 L 16,24 L 24,24 L 28,32 Z" fill="#10b98135" stroke="#10b981" stroke-width="1" x-show="getStatus(25)==='surgery'"/>
                            <path d="M 11,35 C 16,33 24,33 29,35" fill="none" stroke="#f97316" stroke-width="3" stroke-linecap="round" x-show="getStatus(25)==='gingivitis'"/>
                            <path d="M 6,48 C 10,44 30,44 34,48 C 30,56 10,56 6,48 Z" fill="#3b82f610" stroke="#3b82f6" stroke-width="1.5" stroke-dasharray="1,1" x-show="getStatus(25)==='periodontitis'"/>
                            <circle cx="20" cy="68" r="6" fill="#64748b15" stroke="#64748b" stroke-width="1" x-show="getStatus(25)==='periostitis'"/>
                            <circle cx="20" cy="26" r="3.5" fill="#8b5cf6" stroke="white" stroke-width="0.8" x-show="getStatus(25)==='implantation'"/>
                            <circle cx="20" cy="5" r="2.5" fill="#2563eb" x-show="selectedId===25"/>
                        </svg>
                        <svg viewBox="-2 -2 44 89" style="width:34px;height:76px;display:block;" x-show="getStatus(25)==='removal'">
                            <path d="M 15,35 C 14,45 17,58 20,66 C 23,58 26,45 25,35 Z" fill="none" stroke="#cbd5e1" stroke-width="1" stroke-dasharray="2,2"/>
                            <path d="M 13,36 C 13,33 12,28 13,22 C 14,18 17,16 20,16 C 23,16 26,18 27,22 C 28,28 27,33 27,36 Z" fill="none" stroke="#cbd5e1" stroke-width="1" stroke-dasharray="2,2"/>
                            <line x1="14" y1="22" x2="26" y2="36" stroke="#ef4444" stroke-width="2" stroke-linecap="round"/>
                            <line x1="26" y1="22" x2="14" y2="36" stroke="#ef4444" stroke-width="2" stroke-linecap="round"/>
                        </svg>
                        <span style="font-size:10px;font-weight:700;color:#345E9C;margin-top:2px;">25</span>
                    </div>
                    <div @click="selectTooth(24)"
                         :class="selectedId===24?'tooth-selected':''"
                         :style="selectedId===24?'border:2px solid #2563eb;background:#eff6ff;border-radius:10px;':'border:1px solid #B4D3F2;background:#fff;border-radius:10px;'+(getStatus(24)==='removal'?'opacity:0.45;':'')"
                         style="flex:1;min-width:44px;max-width:52px;display:flex;flex-direction:column;align-items:center;padding:5px 2px;cursor:pointer;transition:all .2s;">
                        <svg viewBox="-2 -2 44 89" style="width:34px;height:76px;display:block;overflow:visible;" x-show="getStatus(24)!=='removal'">
                            <g x-show="getStatus(24)==='implantation'">
                                <line x1="10" y1="36" x2="30" y2="36" stroke="#8b5cf6" stroke-width="2" opacity="0.3"/>
                                <path d="M 16,38 L 16,62 C 16,66 18,68 20,68 C 22,68 24,66 24,62 L 24,38 Z" fill="#8b5cf610" stroke="#8b5cf6" stroke-width="1.5"/>
                                <line x1="14" y1="58" x2="26" y2="58" stroke="#8b5cf6" stroke-width="1.5"/>
                                <line x1="15" y1="52" x2="25" y2="52" stroke="#8b5cf6" stroke-width="1.5"/>
                                <line x1="15" y1="46" x2="25" y2="46" stroke="#8b5cf6" stroke-width="1.5"/>
                            </g>
                            <path d="M 15,35 C 14,45 17,58 20,66 C 23,58 26,45 25,35 Z" x-show="getStatus(24)!=='implantation'" :fill="getColor(24).root" :stroke="getColor(24).rootStroke" stroke-width="1"/>
                            <path d="M 13,36 C 13,33 12,28 13,22 C 14,18 17,16 20,16 C 23,16 26,18 27,22 C 28,28 27,33 27,36 Z" :fill="getColor(24).crown" :stroke="getColor(24).stroke" :stroke-width="selectedId===24?'2':'1.2'"/>
                            <path d="M 15,32 C 15,22 25,22 25,32" fill="none" stroke="#e2e8f0" stroke-width="0.8" x-show="getStatus(24)!=='implantation'"/>
                            <path d="M 17,26 C 15,23 15,18 17,16 C 19,15 21,15 23,17 C 25,20 21,26 17,26 Z" fill="#f43f5e40" stroke="#f43f5e" stroke-width="1" x-show="getStatus(24)==='caries'"/>
                            <path d="M 12,32 L 16,24 L 24,24 L 28,32 Z" fill="#10b98135" stroke="#10b981" stroke-width="1" x-show="getStatus(24)==='surgery'"/>
                            <path d="M 11,35 C 16,33 24,33 29,35" fill="none" stroke="#f97316" stroke-width="3" stroke-linecap="round" x-show="getStatus(24)==='gingivitis'"/>
                            <path d="M 6,48 C 10,44 30,44 34,48 C 30,56 10,56 6,48 Z" fill="#3b82f610" stroke="#3b82f6" stroke-width="1.5" stroke-dasharray="1,1" x-show="getStatus(24)==='periodontitis'"/>
                            <circle cx="20" cy="68" r="6" fill="#64748b15" stroke="#64748b" stroke-width="1" x-show="getStatus(24)==='periostitis'"/>
                            <circle cx="20" cy="26" r="3.5" fill="#8b5cf6" stroke="white" stroke-width="0.8" x-show="getStatus(24)==='implantation'"/>
                            <circle cx="20" cy="5" r="2.5" fill="#2563eb" x-show="selectedId===24"/>
                        </svg>
                        <svg viewBox="-2 -2 44 89" style="width:34px;height:76px;display:block;" x-show="getStatus(24)==='removal'">
                            <path d="M 15,35 C 14,45 17,58 20,66 C 23,58 26,45 25,35 Z" fill="none" stroke="#cbd5e1" stroke-width="1" stroke-dasharray="2,2"/>
                            <path d="M 13,36 C 13,33 12,28 13,22 C 14,18 17,16 20,16 C 23,16 26,18 27,22 C 28,28 27,33 27,36 Z" fill="none" stroke="#cbd5e1" stroke-width="1" stroke-dasharray="2,2"/>
                            <line x1="14" y1="22" x2="26" y2="36" stroke="#ef4444" stroke-width="2" stroke-linecap="round"/>
                            <line x1="26" y1="22" x2="14" y2="36" stroke="#ef4444" stroke-width="2" stroke-linecap="round"/>
                        </svg>
                        <span style="font-size:10px;font-weight:700;color:#345E9C;margin-top:2px;">24</span>
                    </div>
                    <div @click="selectTooth(23)"
                         :class="selectedId===23?'tooth-selected':''"
                         :style="selectedId===23?'border:2px solid #2563eb;background:#eff6ff;border-radius:10px;':'border:1px solid #B4D3F2;background:#fff;border-radius:10px;'+(getStatus(23)==='removal'?'opacity:0.45;':'')"
                         style="flex:1;min-width:44px;max-width:52px;display:flex;flex-direction:column;align-items:center;padding:5px 2px;cursor:pointer;transition:all .2s;">
                        <svg viewBox="-2 -2 44 89" style="width:34px;height:76px;display:block;overflow:visible;" x-show="getStatus(23)!=='removal'">
                            <g x-show="getStatus(23)==='implantation'">
                                <line x1="10" y1="36" x2="30" y2="36" stroke="#8b5cf6" stroke-width="2" opacity="0.3"/>
                                <path d="M 16,38 L 16,62 C 16,66 18,68 20,68 C 22,68 24,66 24,62 L 24,38 Z" fill="#8b5cf610" stroke="#8b5cf6" stroke-width="1.5"/>
                                <line x1="14" y1="58" x2="26" y2="58" stroke="#8b5cf6" stroke-width="1.5"/>
                                <line x1="15" y1="52" x2="25" y2="52" stroke="#8b5cf6" stroke-width="1.5"/>
                                <line x1="15" y1="46" x2="25" y2="46" stroke="#8b5cf6" stroke-width="1.5"/>
                            </g>
                            <path d="M 15,35 C 14,45 17,58 20,66 C 23,58 26,45 25,35 Z" x-show="getStatus(23)!=='implantation'" :fill="getColor(23).root" :stroke="getColor(23).rootStroke" stroke-width="1"/>
                            <path d="M 13,36 C 13,33 12,28 13,22 C 14,18 17,16 20,16 C 23,16 26,18 27,22 C 28,28 27,33 27,36 Z" :fill="getColor(23).crown" :stroke="getColor(23).stroke" :stroke-width="selectedId===23?'2':'1.2'"/>
                            <path d="M 15,32 C 15,22 25,22 25,32" fill="none" stroke="#e2e8f0" stroke-width="0.8" x-show="getStatus(23)!=='implantation'"/>
                            <path d="M 17,26 C 15,23 15,18 17,16 C 19,15 21,15 23,17 C 25,20 21,26 17,26 Z" fill="#f43f5e40" stroke="#f43f5e" stroke-width="1" x-show="getStatus(23)==='caries'"/>
                            <path d="M 12,32 L 16,24 L 24,24 L 28,32 Z" fill="#10b98135" stroke="#10b981" stroke-width="1" x-show="getStatus(23)==='surgery'"/>
                            <path d="M 11,35 C 16,33 24,33 29,35" fill="none" stroke="#f97316" stroke-width="3" stroke-linecap="round" x-show="getStatus(23)==='gingivitis'"/>
                            <path d="M 6,48 C 10,44 30,44 34,48 C 30,56 10,56 6,48 Z" fill="#3b82f610" stroke="#3b82f6" stroke-width="1.5" stroke-dasharray="1,1" x-show="getStatus(23)==='periodontitis'"/>
                            <circle cx="20" cy="68" r="6" fill="#64748b15" stroke="#64748b" stroke-width="1" x-show="getStatus(23)==='periostitis'"/>
                            <circle cx="20" cy="26" r="3.5" fill="#8b5cf6" stroke="white" stroke-width="0.8" x-show="getStatus(23)==='implantation'"/>
                            <circle cx="20" cy="5" r="2.5" fill="#2563eb" x-show="selectedId===23"/>
                        </svg>
                        <svg viewBox="-2 -2 44 89" style="width:34px;height:76px;display:block;" x-show="getStatus(23)==='removal'">
                            <path d="M 15,35 C 14,45 17,58 20,66 C 23,58 26,45 25,35 Z" fill="none" stroke="#cbd5e1" stroke-width="1" stroke-dasharray="2,2"/>
                            <path d="M 13,36 C 13,33 12,28 13,22 C 14,18 17,16 20,16 C 23,16 26,18 27,22 C 28,28 27,33 27,36 Z" fill="none" stroke="#cbd5e1" stroke-width="1" stroke-dasharray="2,2"/>
                            <line x1="14" y1="22" x2="26" y2="36" stroke="#ef4444" stroke-width="2" stroke-linecap="round"/>
                            <line x1="26" y1="22" x2="14" y2="36" stroke="#ef4444" stroke-width="2" stroke-linecap="round"/>
                        </svg>
                        <span style="font-size:10px;font-weight:700;color:#345E9C;margin-top:2px;">23</span>
                    </div>
                    <div @click="selectTooth(22)"
                         :class="selectedId===22?'tooth-selected':''"
                         :style="selectedId===22?'border:2px solid #2563eb;background:#eff6ff;border-radius:10px;':'border:1px solid #B4D3F2;background:#fff;border-radius:10px;'+(getStatus(22)==='removal'?'opacity:0.45;':'')"
                         style="flex:1;min-width:44px;max-width:52px;display:flex;flex-direction:column;align-items:center;padding:5px 2px;cursor:pointer;transition:all .2s;">
                        <svg viewBox="-2 -2 44 89" style="width:34px;height:76px;display:block;overflow:visible;" x-show="getStatus(22)!=='removal'">
                            <g x-show="getStatus(22)==='implantation'">
                                <line x1="10" y1="36" x2="30" y2="36" stroke="#8b5cf6" stroke-width="2" opacity="0.3"/>
                                <path d="M 16,38 L 16,62 C 16,66 18,68 20,68 C 22,68 24,66 24,62 L 24,38 Z" fill="#8b5cf610" stroke="#8b5cf6" stroke-width="1.5"/>
                                <line x1="14" y1="58" x2="26" y2="58" stroke="#8b5cf6" stroke-width="1.5"/>
                                <line x1="15" y1="52" x2="25" y2="52" stroke="#8b5cf6" stroke-width="1.5"/>
                                <line x1="15" y1="46" x2="25" y2="46" stroke="#8b5cf6" stroke-width="1.5"/>
                            </g>
                            <path d="M 14,35 C 13,48 17,68 20,76 C 23,68 27,48 26,35 Z" x-show="getStatus(22)!=='implantation'" :fill="getColor(22).root" :stroke="getColor(22).rootStroke" stroke-width="1"/>
                            <path d="M 13,36 C 13,33 12,28 14,22 C 15,19 17,15 20,13 C 23,15 25,19 26,22 C 28,28 27,33 27,36 Z" :fill="getColor(22).crown" :stroke="getColor(22).stroke" :stroke-width="selectedId===22?'2':'1.2'"/>
                            <path d="M 15,32 C 15,22 25,22 25,32" fill="none" stroke="#e2e8f0" stroke-width="0.8" x-show="getStatus(22)!=='implantation'"/>
                            <path d="M 17,26 C 15,23 15,18 17,16 C 19,15 21,15 23,17 C 25,20 21,26 17,26 Z" fill="#f43f5e40" stroke="#f43f5e" stroke-width="1" x-show="getStatus(22)==='caries'"/>
                            <path d="M 12,32 L 16,24 L 24,24 L 28,32 Z" fill="#10b98135" stroke="#10b981" stroke-width="1" x-show="getStatus(22)==='surgery'"/>
                            <path d="M 11,35 C 16,33 24,33 29,35" fill="none" stroke="#f97316" stroke-width="3" stroke-linecap="round" x-show="getStatus(22)==='gingivitis'"/>
                            <path d="M 6,48 C 10,44 30,44 34,48 C 30,56 10,56 6,48 Z" fill="#3b82f610" stroke="#3b82f6" stroke-width="1.5" stroke-dasharray="1,1" x-show="getStatus(22)==='periodontitis'"/>
                            <circle cx="20" cy="68" r="6" fill="#64748b15" stroke="#64748b" stroke-width="1" x-show="getStatus(22)==='periostitis'"/>
                            <circle cx="20" cy="26" r="3.5" fill="#8b5cf6" stroke="white" stroke-width="0.8" x-show="getStatus(22)==='implantation'"/>
                            <circle cx="20" cy="5" r="2.5" fill="#2563eb" x-show="selectedId===22"/>
                        </svg>
                        <svg viewBox="-2 -2 44 89" style="width:34px;height:76px;display:block;" x-show="getStatus(22)==='removal'">
                            <path d="M 14,35 C 13,48 17,68 20,76 C 23,68 27,48 26,35 Z" fill="none" stroke="#cbd5e1" stroke-width="1" stroke-dasharray="2,2"/>
                            <path d="M 13,36 C 13,33 12,28 14,22 C 15,19 17,15 20,13 C 23,15 25,19 26,22 C 28,28 27,33 27,36 Z" fill="none" stroke="#cbd5e1" stroke-width="1" stroke-dasharray="2,2"/>
                            <line x1="14" y1="22" x2="26" y2="36" stroke="#ef4444" stroke-width="2" stroke-linecap="round"/>
                            <line x1="26" y1="22" x2="14" y2="36" stroke="#ef4444" stroke-width="2" stroke-linecap="round"/>
                        </svg>
                        <span style="font-size:10px;font-weight:700;color:#345E9C;margin-top:2px;">22</span>
                    </div>
                    <div @click="selectTooth(21)"
                         :class="selectedId===21?'tooth-selected':''"
                         :style="selectedId===21?'border:2px solid #2563eb;background:#eff6ff;border-radius:10px;':'border:1px solid #B4D3F2;background:#fff;border-radius:10px;'+(getStatus(21)==='removal'?'opacity:0.45;':'')"
                         style="flex:1;min-width:44px;max-width:52px;display:flex;flex-direction:column;align-items:center;padding:5px 2px;cursor:pointer;transition:all .2s;">
                        <svg viewBox="-2 -2 44 89" style="width:34px;height:76px;display:block;overflow:visible;" x-show="getStatus(21)!=='removal'">
                            <g x-show="getStatus(21)==='implantation'">
                                <line x1="10" y1="36" x2="30" y2="36" stroke="#8b5cf6" stroke-width="2" opacity="0.3"/>
                                <path d="M 16,38 L 16,62 C 16,66 18,68 20,68 C 22,68 24,66 24,62 L 24,38 Z" fill="#8b5cf610" stroke="#8b5cf6" stroke-width="1.5"/>
                                <line x1="14" y1="58" x2="26" y2="58" stroke="#8b5cf6" stroke-width="1.5"/>
                                <line x1="15" y1="52" x2="25" y2="52" stroke="#8b5cf6" stroke-width="1.5"/>
                                <line x1="15" y1="46" x2="25" y2="46" stroke="#8b5cf6" stroke-width="1.5"/>
                            </g>
                            <path d="M 13,35 C 12,45 15,62 20,68 C 25,62 28,45 27,35 Z" x-show="getStatus(21)!=='implantation'" :fill="getColor(21).root" :stroke="getColor(21).rootStroke" stroke-width="1"/>
                            <path d="M 12,36 C 12,34 11,30 11,27 C 11,23 14,15 17,14 C 18,14 19,16 20,16 C 21,16 22,14 23,14 C 26,15 29,23 29,27 C 29,30 28,34 28,36 Z" :fill="getColor(21).crown" :stroke="getColor(21).stroke" :stroke-width="selectedId===21?'2':'1.2'"/>
                            <path d="M 15,32 C 15,22 25,22 25,32" fill="none" stroke="#e2e8f0" stroke-width="0.8" x-show="getStatus(21)!=='implantation'"/>
                            <path d="M 17,26 C 15,23 15,18 17,16 C 19,15 21,15 23,17 C 25,20 21,26 17,26 Z" fill="#f43f5e40" stroke="#f43f5e" stroke-width="1" x-show="getStatus(21)==='caries'"/>
                            <path d="M 12,32 L 16,24 L 24,24 L 28,32 Z" fill="#10b98135" stroke="#10b981" stroke-width="1" x-show="getStatus(21)==='surgery'"/>
                            <path d="M 11,35 C 16,33 24,33 29,35" fill="none" stroke="#f97316" stroke-width="3" stroke-linecap="round" x-show="getStatus(21)==='gingivitis'"/>
                            <path d="M 6,48 C 10,44 30,44 34,48 C 30,56 10,56 6,48 Z" fill="#3b82f610" stroke="#3b82f6" stroke-width="1.5" stroke-dasharray="1,1" x-show="getStatus(21)==='periodontitis'"/>
                            <circle cx="20" cy="68" r="6" fill="#64748b15" stroke="#64748b" stroke-width="1" x-show="getStatus(21)==='periostitis'"/>
                            <circle cx="20" cy="26" r="3.5" fill="#8b5cf6" stroke="white" stroke-width="0.8" x-show="getStatus(21)==='implantation'"/>
                            <circle cx="20" cy="5" r="2.5" fill="#2563eb" x-show="selectedId===21"/>
                        </svg>
                        <svg viewBox="-2 -2 44 89" style="width:34px;height:76px;display:block;" x-show="getStatus(21)==='removal'">
                            <path d="M 13,35 C 12,45 15,62 20,68 C 25,62 28,45 27,35 Z" fill="none" stroke="#cbd5e1" stroke-width="1" stroke-dasharray="2,2"/>
                            <path d="M 12,36 C 12,34 11,30 11,27 C 11,23 14,15 17,14 C 18,14 19,16 20,16 C 21,16 22,14 23,14 C 26,15 29,23 29,27 C 29,30 28,34 28,36 Z" fill="none" stroke="#cbd5e1" stroke-width="1" stroke-dasharray="2,2"/>
                            <line x1="14" y1="22" x2="26" y2="36" stroke="#ef4444" stroke-width="2" stroke-linecap="round"/>
                            <line x1="26" y1="22" x2="14" y2="36" stroke="#ef4444" stroke-width="2" stroke-linecap="round"/>
                        </svg>
                        <span style="font-size:10px;font-weight:700;color:#345E9C;margin-top:2px;">21</span>
                    </div>
                    <div @click="selectTooth(20)"
                         :class="selectedId===20?'tooth-selected':''"
                         :style="selectedId===20?'border:2px solid #2563eb;background:#eff6ff;border-radius:10px;':'border:1px solid #B4D3F2;background:#fff;border-radius:10px;'+(getStatus(20)==='removal'?'opacity:0.45;':'')"
                         style="flex:1;min-width:44px;max-width:52px;display:flex;flex-direction:column;align-items:center;padding:5px 2px;cursor:pointer;transition:all .2s;">
                        <svg viewBox="-2 -2 44 89" style="width:34px;height:76px;display:block;overflow:visible;" x-show="getStatus(20)!=='removal'">
                            <g x-show="getStatus(20)==='implantation'">
                                <line x1="10" y1="36" x2="30" y2="36" stroke="#8b5cf6" stroke-width="2" opacity="0.3"/>
                                <path d="M 16,38 L 16,62 C 16,66 18,68 20,68 C 22,68 24,66 24,62 L 24,38 Z" fill="#8b5cf610" stroke="#8b5cf6" stroke-width="1.5"/>
                                <line x1="14" y1="58" x2="26" y2="58" stroke="#8b5cf6" stroke-width="1.5"/>
                                <line x1="15" y1="52" x2="25" y2="52" stroke="#8b5cf6" stroke-width="1.5"/>
                                <line x1="15" y1="46" x2="25" y2="46" stroke="#8b5cf6" stroke-width="1.5"/>
                            </g>
                            <path d="M 13,35 C 12,45 15,62 20,68 C 25,62 28,45 27,35 Z" x-show="getStatus(20)!=='implantation'" :fill="getColor(20).root" :stroke="getColor(20).rootStroke" stroke-width="1"/>
                            <path d="M 12,36 C 12,34 11,30 11,27 C 11,23 14,15 17,14 C 18,14 19,16 20,16 C 21,16 22,14 23,14 C 26,15 29,23 29,27 C 29,30 28,34 28,36 Z" :fill="getColor(20).crown" :stroke="getColor(20).stroke" :stroke-width="selectedId===20?'2':'1.2'"/>
                            <path d="M 15,32 C 15,22 25,22 25,32" fill="none" stroke="#e2e8f0" stroke-width="0.8" x-show="getStatus(20)!=='implantation'"/>
                            <path d="M 17,26 C 15,23 15,18 17,16 C 19,15 21,15 23,17 C 25,20 21,26 17,26 Z" fill="#f43f5e40" stroke="#f43f5e" stroke-width="1" x-show="getStatus(20)==='caries'"/>
                            <path d="M 12,32 L 16,24 L 24,24 L 28,32 Z" fill="#10b98135" stroke="#10b981" stroke-width="1" x-show="getStatus(20)==='surgery'"/>
                            <path d="M 11,35 C 16,33 24,33 29,35" fill="none" stroke="#f97316" stroke-width="3" stroke-linecap="round" x-show="getStatus(20)==='gingivitis'"/>
                            <path d="M 6,48 C 10,44 30,44 34,48 C 30,56 10,56 6,48 Z" fill="#3b82f610" stroke="#3b82f6" stroke-width="1.5" stroke-dasharray="1,1" x-show="getStatus(20)==='periodontitis'"/>
                            <circle cx="20" cy="68" r="6" fill="#64748b15" stroke="#64748b" stroke-width="1" x-show="getStatus(20)==='periostitis'"/>
                            <circle cx="20" cy="26" r="3.5" fill="#8b5cf6" stroke="white" stroke-width="0.8" x-show="getStatus(20)==='implantation'"/>
                            <circle cx="20" cy="5" r="2.5" fill="#2563eb" x-show="selectedId===20"/>
                        </svg>
                        <svg viewBox="-2 -2 44 89" style="width:34px;height:76px;display:block;" x-show="getStatus(20)==='removal'">
                            <path d="M 13,35 C 12,45 15,62 20,68 C 25,62 28,45 27,35 Z" fill="none" stroke="#cbd5e1" stroke-width="1" stroke-dasharray="2,2"/>
                            <path d="M 12,36 C 12,34 11,30 11,27 C 11,23 14,15 17,14 C 18,14 19,16 20,16 C 21,16 22,14 23,14 C 26,15 29,23 29,27 C 29,30 28,34 28,36 Z" fill="none" stroke="#cbd5e1" stroke-width="1" stroke-dasharray="2,2"/>
                            <line x1="14" y1="22" x2="26" y2="36" stroke="#ef4444" stroke-width="2" stroke-linecap="round"/>
                            <line x1="26" y1="22" x2="14" y2="36" stroke="#ef4444" stroke-width="2" stroke-linecap="round"/>
                        </svg>
                        <span style="font-size:10px;font-weight:700;color:#345E9C;margin-top:2px;">20</span>
                    </div>
                    <div @click="selectTooth(19)"
                         :class="selectedId===19?'tooth-selected':''"
                         :style="selectedId===19?'border:2px solid #2563eb;background:#eff6ff;border-radius:10px;':'border:1px solid #B4D3F2;background:#fff;border-radius:10px;'+(getStatus(19)==='removal'?'opacity:0.45;':'')"
                         style="flex:1;min-width:44px;max-width:52px;display:flex;flex-direction:column;align-items:center;padding:5px 2px;cursor:pointer;transition:all .2s;">
                        <svg viewBox="-2 -2 44 89" style="width:34px;height:76px;display:block;overflow:visible;" x-show="getStatus(19)!=='removal'">
                            <g x-show="getStatus(19)==='implantation'">
                                <line x1="10" y1="36" x2="30" y2="36" stroke="#8b5cf6" stroke-width="2" opacity="0.3"/>
                                <path d="M 16,38 L 16,62 C 16,66 18,68 20,68 C 22,68 24,66 24,62 L 24,38 Z" fill="#8b5cf610" stroke="#8b5cf6" stroke-width="1.5"/>
                                <line x1="14" y1="58" x2="26" y2="58" stroke="#8b5cf6" stroke-width="1.5"/>
                                <line x1="15" y1="52" x2="25" y2="52" stroke="#8b5cf6" stroke-width="1.5"/>
                                <line x1="15" y1="46" x2="25" y2="46" stroke="#8b5cf6" stroke-width="1.5"/>
                            </g>
                            <path d="M 12,35 C 10,48 7,56 9,68 C 10,72 14,70 16,56 C 17,68 21,72 23,68 C 25,64 29,48 28,35 C 24,33 16,33 12,35 Z" x-show="getStatus(19)!=='implantation'" :fill="getColor(19).root" :stroke="getColor(19).rootStroke" stroke-width="1"/>
                            <path d="M 11,36 C 11,34 9,30 9,26 C 9,22 11,14 14,12 C 16,11 18,15 20,15 C 22,15 24,11 26,12 C 29,14 31,22 31,26 C 31,30 29,34 29,36 C 25,34 15,34 11,36 Z" :fill="getColor(19).crown" :stroke="getColor(19).stroke" :stroke-width="selectedId===19?'2':'1.2'"/>
                            <path d="M 15,32 C 15,22 25,22 25,32" fill="none" stroke="#e2e8f0" stroke-width="0.8" x-show="getStatus(19)!=='implantation'"/>
                            <path d="M 17,26 C 15,23 15,18 17,16 C 19,15 21,15 23,17 C 25,20 21,26 17,26 Z" fill="#f43f5e40" stroke="#f43f5e" stroke-width="1" x-show="getStatus(19)==='caries'"/>
                            <path d="M 12,32 L 16,24 L 24,24 L 28,32 Z" fill="#10b98135" stroke="#10b981" stroke-width="1" x-show="getStatus(19)==='surgery'"/>
                            <path d="M 11,35 C 16,33 24,33 29,35" fill="none" stroke="#f97316" stroke-width="3" stroke-linecap="round" x-show="getStatus(19)==='gingivitis'"/>
                            <path d="M 6,48 C 10,44 30,44 34,48 C 30,56 10,56 6,48 Z" fill="#3b82f610" stroke="#3b82f6" stroke-width="1.5" stroke-dasharray="1,1" x-show="getStatus(19)==='periodontitis'"/>
                            <circle cx="20" cy="68" r="6" fill="#64748b15" stroke="#64748b" stroke-width="1" x-show="getStatus(19)==='periostitis'"/>
                            <circle cx="20" cy="26" r="3.5" fill="#8b5cf6" stroke="white" stroke-width="0.8" x-show="getStatus(19)==='implantation'"/>
                            <circle cx="20" cy="5" r="2.5" fill="#2563eb" x-show="selectedId===19"/>
                        </svg>
                        <svg viewBox="-2 -2 44 89" style="width:34px;height:76px;display:block;" x-show="getStatus(19)==='removal'">
                            <path d="M 12,35 C 10,48 7,56 9,68 C 10,72 14,70 16,56 C 17,68 21,72 23,68 C 25,64 29,48 28,35 C 24,33 16,33 12,35 Z" fill="none" stroke="#cbd5e1" stroke-width="1" stroke-dasharray="2,2"/>
                            <path d="M 11,36 C 11,34 9,30 9,26 C 9,22 11,14 14,12 C 16,11 18,15 20,15 C 22,15 24,11 26,12 C 29,14 31,22 31,26 C 31,30 29,34 29,36 C 25,34 15,34 11,36 Z" fill="none" stroke="#cbd5e1" stroke-width="1" stroke-dasharray="2,2"/>
                            <line x1="14" y1="22" x2="26" y2="36" stroke="#ef4444" stroke-width="2" stroke-linecap="round"/>
                            <line x1="26" y1="22" x2="14" y2="36" stroke="#ef4444" stroke-width="2" stroke-linecap="round"/>
                        </svg>
                        <span style="font-size:10px;font-weight:700;color:#345E9C;margin-top:2px;">19</span>
                    </div>
                    <div @click="selectTooth(18)"
                         :class="selectedId===18?'tooth-selected':''"
                         :style="selectedId===18?'border:2px solid #2563eb;background:#eff6ff;border-radius:10px;':'border:1px solid #B4D3F2;background:#fff;border-radius:10px;'+(getStatus(18)==='removal'?'opacity:0.45;':'')"
                         style="flex:1;min-width:44px;max-width:52px;display:flex;flex-direction:column;align-items:center;padding:5px 2px;cursor:pointer;transition:all .2s;">
                        <svg viewBox="-2 -2 44 89" style="width:34px;height:76px;display:block;overflow:visible;" x-show="getStatus(18)!=='removal'">
                            <g x-show="getStatus(18)==='implantation'">
                                <line x1="10" y1="36" x2="30" y2="36" stroke="#8b5cf6" stroke-width="2" opacity="0.3"/>
                                <path d="M 16,38 L 16,62 C 16,66 18,68 20,68 C 22,68 24,66 24,62 L 24,38 Z" fill="#8b5cf610" stroke="#8b5cf6" stroke-width="1.5"/>
                                <line x1="14" y1="58" x2="26" y2="58" stroke="#8b5cf6" stroke-width="1.5"/>
                                <line x1="15" y1="52" x2="25" y2="52" stroke="#8b5cf6" stroke-width="1.5"/>
                                <line x1="15" y1="46" x2="25" y2="46" stroke="#8b5cf6" stroke-width="1.5"/>
                            </g>
                            <path d="M 12,35 C 10,48 7,56 9,68 C 10,72 14,70 16,56 C 17,68 21,72 23,68 C 25,64 29,48 28,35 C 24,33 16,33 12,35 Z" x-show="getStatus(18)!=='implantation'" :fill="getColor(18).root" :stroke="getColor(18).rootStroke" stroke-width="1"/>
                            <path d="M 11,36 C 11,34 9,30 9,26 C 9,22 11,14 14,12 C 16,11 18,15 20,15 C 22,15 24,11 26,12 C 29,14 31,22 31,26 C 31,30 29,34 29,36 C 25,34 15,34 11,36 Z" :fill="getColor(18).crown" :stroke="getColor(18).stroke" :stroke-width="selectedId===18?'2':'1.2'"/>
                            <path d="M 15,32 C 15,22 25,22 25,32" fill="none" stroke="#e2e8f0" stroke-width="0.8" x-show="getStatus(18)!=='implantation'"/>
                            <path d="M 17,26 C 15,23 15,18 17,16 C 19,15 21,15 23,17 C 25,20 21,26 17,26 Z" fill="#f43f5e40" stroke="#f43f5e" stroke-width="1" x-show="getStatus(18)==='caries'"/>
                            <path d="M 12,32 L 16,24 L 24,24 L 28,32 Z" fill="#10b98135" stroke="#10b981" stroke-width="1" x-show="getStatus(18)==='surgery'"/>
                            <path d="M 11,35 C 16,33 24,33 29,35" fill="none" stroke="#f97316" stroke-width="3" stroke-linecap="round" x-show="getStatus(18)==='gingivitis'"/>
                            <path d="M 6,48 C 10,44 30,44 34,48 C 30,56 10,56 6,48 Z" fill="#3b82f610" stroke="#3b82f6" stroke-width="1.5" stroke-dasharray="1,1" x-show="getStatus(18)==='periodontitis'"/>
                            <circle cx="20" cy="68" r="6" fill="#64748b15" stroke="#64748b" stroke-width="1" x-show="getStatus(18)==='periostitis'"/>
                            <circle cx="20" cy="26" r="3.5" fill="#8b5cf6" stroke="white" stroke-width="0.8" x-show="getStatus(18)==='implantation'"/>
                            <circle cx="20" cy="5" r="2.5" fill="#2563eb" x-show="selectedId===18"/>
                        </svg>
                        <svg viewBox="-2 -2 44 89" style="width:34px;height:76px;display:block;" x-show="getStatus(18)==='removal'">
                            <path d="M 12,35 C 10,48 7,56 9,68 C 10,72 14,70 16,56 C 17,68 21,72 23,68 C 25,64 29,48 28,35 C 24,33 16,33 12,35 Z" fill="none" stroke="#cbd5e1" stroke-width="1" stroke-dasharray="2,2"/>
                            <path d="M 11,36 C 11,34 9,30 9,26 C 9,22 11,14 14,12 C 16,11 18,15 20,15 C 22,15 24,11 26,12 C 29,14 31,22 31,26 C 31,30 29,34 29,36 C 25,34 15,34 11,36 Z" fill="none" stroke="#cbd5e1" stroke-width="1" stroke-dasharray="2,2"/>
                            <line x1="14" y1="22" x2="26" y2="36" stroke="#ef4444" stroke-width="2" stroke-linecap="round"/>
                            <line x1="26" y1="22" x2="14" y2="36" stroke="#ef4444" stroke-width="2" stroke-linecap="round"/>
                        </svg>
                        <span style="font-size:10px;font-weight:700;color:#345E9C;margin-top:2px;">18</span>
                    </div>
                    <div @click="selectTooth(17)"
                         :class="selectedId===17?'tooth-selected':''"
                         :style="selectedId===17?'border:2px solid #2563eb;background:#eff6ff;border-radius:10px;':'border:1px solid #B4D3F2;background:#fff;border-radius:10px;'+(getStatus(17)==='removal'?'opacity:0.45;':'')"
                         style="flex:1;min-width:44px;max-width:52px;display:flex;flex-direction:column;align-items:center;padding:5px 2px;cursor:pointer;transition:all .2s;">
                        <svg viewBox="-2 -2 44 89" style="width:34px;height:76px;display:block;overflow:visible;" x-show="getStatus(17)!=='removal'">
                            <g x-show="getStatus(17)==='implantation'">
                                <line x1="10" y1="36" x2="30" y2="36" stroke="#8b5cf6" stroke-width="2" opacity="0.3"/>
                                <path d="M 16,38 L 16,62 C 16,66 18,68 20,68 C 22,68 24,66 24,62 L 24,38 Z" fill="#8b5cf610" stroke="#8b5cf6" stroke-width="1.5"/>
                                <line x1="14" y1="58" x2="26" y2="58" stroke="#8b5cf6" stroke-width="1.5"/>
                                <line x1="15" y1="52" x2="25" y2="52" stroke="#8b5cf6" stroke-width="1.5"/>
                                <line x1="15" y1="46" x2="25" y2="46" stroke="#8b5cf6" stroke-width="1.5"/>
                            </g>
                            <path d="M 12,35 C 10,48 7,56 9,68 C 10,72 14,70 16,56 C 17,68 21,72 23,68 C 25,64 29,48 28,35 C 24,33 16,33 12,35 Z" x-show="getStatus(17)!=='implantation'" :fill="getColor(17).root" :stroke="getColor(17).rootStroke" stroke-width="1"/>
                            <path d="M 11,36 C 11,34 9,30 9,26 C 9,22 11,14 14,12 C 16,11 18,15 20,15 C 22,15 24,11 26,12 C 29,14 31,22 31,26 C 31,30 29,34 29,36 C 25,34 15,34 11,36 Z" :fill="getColor(17).crown" :stroke="getColor(17).stroke" :stroke-width="selectedId===17?'2':'1.2'"/>
                            <path d="M 15,32 C 15,22 25,22 25,32" fill="none" stroke="#e2e8f0" stroke-width="0.8" x-show="getStatus(17)!=='implantation'"/>
                            <path d="M 17,26 C 15,23 15,18 17,16 C 19,15 21,15 23,17 C 25,20 21,26 17,26 Z" fill="#f43f5e40" stroke="#f43f5e" stroke-width="1" x-show="getStatus(17)==='caries'"/>
                            <path d="M 12,32 L 16,24 L 24,24 L 28,32 Z" fill="#10b98135" stroke="#10b981" stroke-width="1" x-show="getStatus(17)==='surgery'"/>
                            <path d="M 11,35 C 16,33 24,33 29,35" fill="none" stroke="#f97316" stroke-width="3" stroke-linecap="round" x-show="getStatus(17)==='gingivitis'"/>
                            <path d="M 6,48 C 10,44 30,44 34,48 C 30,56 10,56 6,48 Z" fill="#3b82f610" stroke="#3b82f6" stroke-width="1.5" stroke-dasharray="1,1" x-show="getStatus(17)==='periodontitis'"/>
                            <circle cx="20" cy="68" r="6" fill="#64748b15" stroke="#64748b" stroke-width="1" x-show="getStatus(17)==='periostitis'"/>
                            <circle cx="20" cy="26" r="3.5" fill="#8b5cf6" stroke="white" stroke-width="0.8" x-show="getStatus(17)==='implantation'"/>
                            <circle cx="20" cy="5" r="2.5" fill="#2563eb" x-show="selectedId===17"/>
                        </svg>
                        <svg viewBox="-2 -2 44 89" style="width:34px;height:76px;display:block;" x-show="getStatus(17)==='removal'">
                            <path d="M 12,35 C 10,48 7,56 9,68 C 10,72 14,70 16,56 C 17,68 21,72 23,68 C 25,64 29,48 28,35 C 24,33 16,33 12,35 Z" fill="none" stroke="#cbd5e1" stroke-width="1" stroke-dasharray="2,2"/>
                            <path d="M 11,36 C 11,34 9,30 9,26 C 9,22 11,14 14,12 C 16,11 18,15 20,15 C 22,15 24,11 26,12 C 29,14 31,22 31,26 C 31,30 29,34 29,36 C 25,34 15,34 11,36 Z" fill="none" stroke="#cbd5e1" stroke-width="1" stroke-dasharray="2,2"/>
                            <line x1="14" y1="22" x2="26" y2="36" stroke="#ef4444" stroke-width="2" stroke-linecap="round"/>
                            <line x1="26" y1="22" x2="14" y2="36" stroke="#ef4444" stroke-width="2" stroke-linecap="round"/>
                        </svg>
                        <span style="font-size:10px;font-weight:700;color:#345E9C;margin-top:2px;">17</span>
                    </div>
                </div>
                <div style="display:flex;justify-content:space-between;font-size:11px;font-weight:700;color:#5C95D1;padding:0 4px;">
                    <span>الجهة اليمنى للمريض</span>
                    <span style="color:#1D63B8;">الفك السفلي — MANDIBLE</span>
                    <span>الجهة اليسرى للمريض</span>
                </div>
            </div>
                </div>

            </div>

            <!-- Legend & Tip at the bottom of the combined card -->
            <div style="border-top:1px solid #f1f5f9;padding-top:16px;margin-top:10px;display:flex;flex-direction:column;gap:12px;width:100%;">
                {{-- legend --}}
            <div style="display:flex;flex-wrap:wrap;gap:6px;margin-top:8px;">
                @foreach([
                    ['st'=>'healthy',      'label'=>'سليم',        'color'=>'#22c55e'],
                    ['st'=>'caries',       'label'=>'تسوس نشط',    'color'=>'#f43f5e'],
                    ['st'=>'implantation', 'label'=>'زراعة السن',  'color'=>'#8b5cf6'],
                    ['st'=>'removal',      'label'=>'مخلوع / مفقود','color'=>'#94a3b8'],
                    ['st'=>'gingivitis',   'label'=>'التهاب اللثة','color'=>'#f97316'],
                    ['st'=>'periodontitis','label'=>'دواعم السن',  'color'=>'#3b82f6'],
                    ['st'=>'surgery',      'label'=>'جراحة اللثة/السن','color'=>'#10b981'],
                    ['st'=>'periostitis',  'label'=>'التهاب السمحاق','color'=>'#64748b'],
                ] as $leg)
                <span style="display:flex;align-items:center;gap:4px;font-size:10px;font-weight:600;color:#334155;background:#fff;border:1px solid #E6F0FA;padding:2px 8px;border-radius:20px;">
                    <span style="width:8px;height:8px;border-radius:50%;background:{{ $leg['color'] }};display:inline-block;"></span>
                    {{ $leg['label'] }}
                </span>
                @endforeach
            </div>
                <div style="font-size:11px;font-weight:700;color:#2563eb;text-align:center;background:#eff6ff;padding:8px 14px;border-radius:20px;border:1px solid #dbeafe;width:100%;">
                    💡 أنقر فوق أي سن في القوس أو الجدول لتحديث بياناته الطبية فوراً.
                </div>
            </div>

        </div>
    </div> {{-- End of ROW 1 --}}

    {{-- ============ ROW 2: STATS CARD ============ --}}
    <div style="display:flex;flex-direction:row;gap:20px;flex-wrap:wrap;width:100%;margin-top:10px;flex:1;">
        {{-- توزيع الحالات --}}
        <div style="flex:1;min-width:45%;background:#ffffff;border:1px solid #e2e8f0;border-radius:16px;padding:24px;box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05), 0 2px 4px -1px rgba(0, 0, 0, 0.03);display:flex;flex-direction:column;">
            <h4 style="margin:0 0 4px 0;font-size:14px;font-weight:700;color:#0F2D4A;">توزيع الحالات والنسب السريرية النشطة</h4>
            <p style="margin:0 0 14px 0;font-size:11px;color:#5C95D1;">تقارير إحصائية سريعة تمثل الحالة العامة لصحة الفم واللثة</p>

            {{-- Bar chart (static bars with Alpine) --}}
            <div class="bar-chart-container" style="display:flex;align-items:flex-end;gap:14px;padding:0 4px;margin-bottom:8px;">
                @foreach([
                    ['st'=>'caries',       'label'=>'تسوس',    'color'=>'#f43f5e'],
                    ['st'=>'surgery',      'label'=>'جراحة',   'color'=>'#10b981'],
                    ['st'=>'implantation', 'label'=>'زراعة',   'color'=>'#8b5cf6'],
                    ['st'=>'gingivitis',   'label'=>'التهاب لثة','color'=>'#f97316'],
                    ['st'=>'periodontitis','label'=>'دواعم',   'color'=>'#3b82f6'],
                    ['st'=>'removal',      'label'=>'مخلوع',   'color'=>'#94a3b8'],
                    ['st'=>'periostitis',  'label'=>'سمحاق',   'color'=>'#64748b'],
                ] as $bar)
                <div style="flex:1;display:flex;flex-direction:column;align-items:center;justify-content:flex-end;gap:6px;height:100%;">
                    <span style="font-size:14px;font-weight:800;color:#334155;" x-text="getStatusPercentage('{{ $bar['st'] }}') + '%'"></span>
                    <div style="width:100%;max-width:52px;background:#E6F0FA;border-radius:8px;overflow:hidden;display:flex;align-items:flex-end;flex:1;">
                        <div :style="`height:${getStatusPercentage('{{ $bar['st'] }}')}%;background:{{ $bar['color'] }};width:100%;border-radius:6px 6px 0 0;transition:height .6s;min-height:4px;`"></div>
                    </div>
                    <span style="font-size:11px;font-weight:700;color:#5C95D1;text-align:center;">{{ $bar['label'] }}</span>
                </div>
                @endforeach
            </div>

        </div>
    </div> {{-- End of TAB CONTENT 1 --}}

    {{-- ============ TAB CONTENT 2: APPOINTMENT CALENDAR ============ --}}
    <div x-show="activeTab === 'calendar'" style="display: flex; flex-direction: row; gap: 20px; flex-wrap: wrap; width: 100%;" x-cloak>
        
        {{-- الرزنامة الشهرية (Calendar Card) --}}
        <div style="flex: 1; min-width: 320px; max-width: 420px; background: #ffffff; border: 1px solid #e2e8f0; border-radius: 20px; padding: 24px; box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05), 0 2px 4px -1px rgba(0, 0, 0, 0.03); display: flex; flex-direction: column; gap: 16px;">
            <div style="display: flex; align-items: center; justify-content: space-between; border-bottom: 1px solid #f1f5f9; padding-bottom: 14px;">
                <h4 style="margin: 0; font-size: 15px; font-weight: 800; color: #0F2D4A;">📅 تقويم المواعيد الشهري</h4>
                <div style="display: flex; align-items: center; gap: 8px;">
                    <button type="button" @click="prevMonth()" style="width: 30px; height: 30px; border-radius: 8px; border: 1px solid #e2e8f0; background: #fff; color: #0f172a; font-weight: 700; cursor: pointer; display: flex; align-items: center; justify-content: center; transition: all 0.2s;">
                        ←
                    </button>
                    <span style="font-size: 13px; font-weight: 700; color: #0F2D4A; min-width: 120px; text-align: center;" x-text="getMonthName()"></span>
                    <button type="button" @click="nextMonth()" style="width: 30px; height: 30px; border-radius: 8px; border: 1px solid #e2e8f0; background: #fff; color: #0f172a; font-weight: 700; cursor: pointer; display: flex; align-items: center; justify-content: center; transition: all 0.2s;">
                        →
                    </button>
                </div>
            </div>

            {{-- Days of week headers --}}
            <div style="display: grid; grid-template-columns: repeat(7, 1fr); text-align: center; gap: 6px; font-weight: 700; font-size: 11px; color: #64748b;">
                <template x-for="dayName in ['أحد', 'اثنين', 'ثلاثاء', 'أربعاء', 'خميس', 'جمعة', 'سبت']">
                    <div style="padding: 4px 0;" x-text="dayName"></div>
                </template>
            </div>

            {{-- Calendar cells grid --}}
            <div style="display: grid; grid-template-columns: repeat(7, 1fr); gap: 6px; text-align: center;">
                <template x-for="day in days" :key="day.dateString">
                    <div @click="selectedDateStr = (selectedDateStr === day.dateString ? null : day.dateString)"
                         :style="
                            selectedDateStr === day.dateString
                                ? 'background: #0F2D4A; color: #fff; font-weight: 700; border-color: #0F2D4A; transform: scale(1.05);'
                                : (day.isCurrentMonth
                                    ? 'background: #f8fafc; color: #0f172a; border-color: #f1f5f9;'
                                    : 'background: transparent; color: #cbd5e1; border-color: transparent;')
                         "
                         style="aspect-ratio: 1; border: 1px solid; border-radius: 10px; display: flex; flex-direction: column; align-items: center; justify-content: center; font-size: 12px; font-weight: 600; cursor: pointer; transition: all 0.2s; position: relative;"
                         :class="day.isCurrentMonth ? 'hover-day' : ''">
                        <span x-text="day.day"></span>
                        
                        <!-- Appointment Dot Indicator -->
                        <span x-show="day.hasAppointment"
                              :style="selectedDateStr === day.dateString ? 'background: #10b981;' : 'background: #1D63B8;'"
                              style="position: absolute; bottom: 4px; width: 5px; height: 5px; border-radius: 50%; display: block;"></span>
                    </div>
                </template>
            </div>

            {{-- Active Filter Display --}}
            <div x-show="selectedDateStr" style="background: #eff6ff; border: 1px solid #dbeafe; border-radius: 12px; padding: 12px; display: flex; align-items: center; justify-content: space-between; margin-top: 8px;">
                <div style="display: flex; align-items: center; gap: 6px;">
                    <span style="font-size: 13px;">🔍</span>
                    <span style="font-size: 11px; font-weight: 700; color: #1e40af;">
                        تاريخ التصفية: <span x-text="selectedDateStr ? selectedDateStr.split('-').reverse().join('/') : ''"></span>
                    </span>
                </div>
                <button type="button" @click="selectedDateStr = null" style="background: transparent; border: none; color: #ef4444; font-weight: 800; cursor: pointer; font-size: 12px;">
                    إلغاء التصفية ✖
                </button>
            </div>
        </div>

        {{-- قائمة المواعيد (Appointments List Card) --}}
        <div style="flex: 2; min-width: 320px; background: #ffffff; border: 1px solid #e2e8f0; border-radius: 20px; padding: 24px; box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05), 0 2px 4px -1px rgba(0, 0, 0, 0.03); display: flex; flex-direction: column; gap: 18px;">
            <div style="display: flex; align-items: center; justify-content: space-between; border-bottom: 1px solid #f1f5f9; padding-bottom: 14px;">
                <div>
                    <h4 style="margin: 0; font-size: 15px; font-weight: 800; color: #0F2D4A;">📋 مواعيد المريض المسجلة</h4>
                    <p style="margin: 2px 0 0 0; font-size: 11px; color: #64748b;">تتبع الحجوزات السابقة والقادمة وإدارتها</p>
                </div>
                <a href="/admin/appointments/create?patient={{ $patient['id'] ?? '' }}" 
                   style="background: #1D63B8; color: #fff; font-size: 12px; font-weight: 700; padding: 10px 16px; border-radius: 10px; text-decoration: none; display: flex; align-items: center; gap: 6px; box-shadow: 0 4px 10px rgba(29, 99, 184, 0.25); transition: background 0.2s;">
                    ➕ إضافة موعد جديد
                </a>
            </div>

            {{-- Appointment Grid List --}}
            <div style="display: flex; flex-direction: column; gap: 12px; max-height: 480px; overflow-y: auto; padding-left: 4px;">
                <template x-for="app in getAppointmentsForDate(selectedDateStr)" :key="app.id">
                    <div style="border: 1px solid #f1f5f9; background: #f8fafc; border-radius: 14px; padding: 16px; display: flex; align-items: center; justify-content: space-between; gap: 16px; border-right: 4px solid #1D63B8; transition: all 0.2s;">
                        <div style="display: flex; flex-direction: column; gap: 6px; flex: 1;">
                            {{-- Title & Status --}}
                            <div style="display: flex; align-items: center; gap: 8px; flex-wrap: wrap;">
                                <h5 style="margin: 0; font-size: 14px; font-weight: 800; color: #0F2D4A;" x-text="app.title"></h5>
                                <span :style="
                                    app.status === 'scheduled' ? 'background: #fef3c7; color: #d97706;' :
                                    app.status === 'confirmed' ? 'background: #dbeafe; color: #2563eb;' :
                                    app.status === 'completed' ? 'background: #d1fae5; color: #059669;' :
                                    app.status === 'cancelled' ? 'background: #ffe4e6; color: #e11d48;' :
                                    'background: #f1f5f9; color: #475569;'
                                "
                                style="padding: 2px 10px; border-radius: 20px; font-size: 10px; font-weight: 700;"
                                x-text="app.status_label"></span>
                            </div>
                            
                            {{-- Info Row: Date, Doctor --}}
                            <div style="display: flex; gap: 14px; font-size: 11px; color: #64748b; flex-wrap: wrap;">
                                <span style="display: flex; align-items: center; gap: 4px;">
                                    📅 <span x-text="app.day_name + ' ' + app.formatted_date"></span>
                                </span>
                                <span style="display: flex; align-items: center; gap: 4px;">
                                    ⏰ <span x-text="app.time"></span>
                                </span>
                                <span style="display: flex; align-items: center; gap: 4px;">
                                    👨‍⚕️ <strong style="color: #0F2D4A;" x-text="app.doctor_name"></strong>
                                </span>
                            </div>

                            {{-- Notes --}}
                            <p x-show="app.notes" style="margin: 4px 0 0 0; font-size: 11px; color: #475569; background: #fff; border: 1px dashed #e2e8f0; padding: 6px 10px; border-radius: 8px;" x-text="app.notes"></p>
                        </div>

                        {{-- Action Buttons --}}
                        <div style="display: flex; gap: 6px;">
                            <a :href="'/admin/appointments/' + app.id + '/edit'"
                               style="background: #fff; border: 1px solid #cbd5e1; color: #475569; padding: 8px 12px; border-radius: 8px; font-size: 11px; font-weight: 700; text-decoration: none; text-align: center; cursor: pointer; transition: all 0.2s; display: flex; align-items: center; gap: 4px;">
                                ✏️ تعديل
                            </a>
                        </div>
                    </div>
                </template>

                {{-- Empty State --}}
                <div x-show="getAppointmentsForDate(selectedDateStr).length === 0" 
                     style="text-align: center; padding: 40px 20px; background: #f8fafc; border: 1px dashed #cbd5e1; border-radius: 16px; display: flex; flex-direction: column; align-items: center; gap: 10px; color: #64748b;">
                    <span style="font-size: 32px;">📅</span>
                    <h5 style="margin: 0; font-size: 13px; font-weight: 700; color: #0F2D4A;">لا توجد مواعيد مسجلة</h5>
                    <p style="margin: 0; font-size: 11px;">
                        <span x-show="selectedDateStr">لا توجد مواعيد في اليوم المختار. اضغط على "إلغاء التصفية" لعرض كافة المواعيد.</span>
                        <span x-show="!selectedDateStr">لم يتم جدولة أي مواعيد لهذا المريض بعد.</span>
                    </p>
                </div>
            </div>
        </div>

    </div>

</div>
</x-filament-panels::page>