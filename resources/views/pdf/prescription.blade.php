<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>Prescription / وصفة طبية - {{ $prescription->patient->full_name }}</title>
    <style>
        @font-face { font-family: 'Arial'; }

        * { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: Arial, sans-serif;
            font-size: 13px;
            color: #1a1a2e;
            background: #fff;
            direction: rtl;
            text-align: right;
        }

        /* ===== HEADER ===== */
        .header {
            background: linear-gradient(135deg, #1e40af 0%, #1d4ed8 60%, #2563eb 100%);
            color: white;
            padding: 22px 30px;
            border-radius: 0 0 16px 16px;
            margin-bottom: 22px;
            display: table;
            width: 100%;
        }
        .header-left {
            display: table-cell;
            vertical-align: middle;
            width: 70%;
        }
        .header-right {
            display: table-cell;
            vertical-align: middle;
            text-align: left;
            width: 30%;
            border-right: 2px solid rgba(255,255,255,0.3);
            padding-right: 20px;
        }
        .clinic-name {
            font-size: 26px;
            font-weight: bold;
            letter-spacing: 1px;
            margin-bottom: 4px;
        }
        .clinic-sub {
            font-size: 13px;
            opacity: 0.85;
        }
        .rx-symbol {
            font-size: 48px;
            font-weight: bold;
            opacity: 0.9;
            line-height: 1;
            font-style: italic;
            text-align: left;
            color: #bfdbfe;
        }
        .rx-label {
            font-size: 11px;
            opacity: 0.75;
            text-align: left;
            margin-top: 2px;
        }

        /* ===== PATIENT INFO CARD ===== */
        .info-card {
            border: 1px solid #dbeafe;
            border-radius: 10px;
            padding: 16px 20px;
            margin: 0 20px 18px 20px;
            background: #f0f7ff;
        }
        .info-card-title {
            font-size: 12px;
            font-weight: bold;
            color: #1e40af;
            margin-bottom: 10px;
            padding-bottom: 6px;
            border-bottom: 1px solid #bfdbfe;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        .info-grid {
            width: 100%;
        }
        .info-grid td {
            padding: 4px 6px;
            font-size: 13px;
        }
        .info-label {
            font-weight: bold;
            color: #374151;
            width: 130px;
        }
        .info-value {
            color: #1a1a2e;
        }

        /* ===== DIAGNOSIS ===== */
        .diagnosis-box {
            margin: 0 20px 18px 20px;
            background: #fefce8;
            border: 1px solid #fde68a;
            border-radius: 8px;
            padding: 12px 16px;
        }
        .diagnosis-title {
            font-weight: bold;
            color: #92400e;
            font-size: 12px;
            margin-bottom: 6px;
        }
        .diagnosis-text {
            color: #1a1a2e;
            font-size: 13px;
            line-height: 1.6;
        }

        /* ===== MEDICATIONS TABLE ===== */
        .meds-section {
            margin: 0 20px 20px 20px;
        }
        .section-title {
            background: #1e40af;
            color: white;
            padding: 10px 16px;
            border-radius: 8px 8px 0 0;
            font-size: 13px;
            font-weight: bold;
        }
        .meds-table {
            width: 100%;
            border-collapse: collapse;
            border: 1px solid #dbeafe;
            border-top: none;
            border-radius: 0 0 8px 8px;
            overflow: hidden;
        }
        .meds-table th {
            background: #eff6ff;
            color: #1e40af;
            font-weight: bold;
            font-size: 12px;
            padding: 9px 12px;
            border-bottom: 2px solid #bfdbfe;
            text-align: right;
        }
        .meds-table td {
            padding: 10px 12px;
            border-bottom: 1px solid #e5e7eb;
            font-size: 13px;
            vertical-align: top;
            line-height: 1.5;
        }
        .meds-table tr:last-child td {
            border-bottom: none;
        }
        .meds-table tr:nth-child(even) td {
            background: #f9fbff;
        }
        .drug-name {
            font-weight: bold;
            color: #1e3a8a;
        }
        .drug-instructions {
            font-size: 11px;
            color: #6b7280;
            margin-top: 3px;
            font-style: italic;
        }
        .med-badge {
            display: inline-block;
            background: #dbeafe;
            color: #1e40af;
            border-radius: 4px;
            padding: 2px 7px;
            font-size: 11px;
            font-weight: bold;
        }

        /* ===== NOTES ===== */
        .notes-box {
            margin: 0 20px 20px 20px;
            border: 1px dashed #9ca3af;
            border-radius: 8px;
            padding: 12px 16px;
        }
        .notes-title {
            font-weight: bold;
            color: #374151;
            font-size: 12px;
            margin-bottom: 6px;
        }
        .notes-text {
            color: #4b5563;
            font-size: 12px;
            line-height: 1.6;
        }

        /* ===== SIGNATURE ===== */
        .signature-section {
            display: table;
            width: 100%;
            padding: 0 20px;
            margin-bottom: 20px;
        }
        .sig-left, .sig-right {
            display: table-cell;
            width: 50%;
            vertical-align: top;
        }
        .sig-box {
            border: 1px solid #e5e7eb;
            border-radius: 8px;
            padding: 12px 16px;
            margin: 0 6px;
            height: 80px;
        }
        .sig-label {
            font-size: 11px;
            color: #6b7280;
            margin-bottom: 6px;
            font-weight: bold;
            text-transform: uppercase;
        }
        .sig-name {
            font-size: 14px;
            font-weight: bold;
            color: #1e40af;
        }

        /* ===== FOOTER ===== */
        .footer {
            border-top: 1px solid #e5e7eb;
            padding: 12px 20px;
            text-align: center;
            font-size: 10px;
            color: #9ca3af;
        }
        .footer-brand {
            font-weight: bold;
            color: #6b7280;
        }
    </style>
</head>
<body>

    {{-- HEADER --}}
    <div class="header">
        <div class="header-left">
            <div class="clinic-name">Rotary Dental Clinic</div>
            <div class="clinic-sub">عيادة روتاري لطب الأسنان</div>
        </div>
        <div class="header-right">
            <div class="rx-symbol">Rx</div>
            <div class="rx-label">Medical Prescription / وصفة طبية</div>
        </div>
    </div>

    {{-- PATIENT INFO --}}
    <div class="info-card">
        <div class="info-card-title">👤 Patient Information / بيانات المريض</div>
        <table class="info-grid">
            <tr>
                <td class="info-label">Patient Name / الاسم:</td>
                <td class="info-value"><strong>{{ $prescription->patient->full_name }}</strong></td>
                <td class="info-label">Date / التاريخ:</td>
                <td class="info-value">{{ $prescription->created_at->format('Y-m-d') }}</td>
            </tr>
            <tr>
                <td class="info-label">Record No. / رقم الملف:</td>
                <td class="info-value">{{ $prescription->patient->record_number ?? '—' }}</td>
                <td class="info-label">Doctor / الطبيب:</td>
                <td class="info-value">{{ $prescription->doctor?->full_name ?? '—' }}</td>
            </tr>
            @if($prescription->patient->birth_date)
            <tr>
                <td class="info-label">Date of Birth / الميلاد:</td>
                <td class="info-value">{{ $prescription->patient->birth_date->format('Y-m-d') }}</td>
                <td class="info-label">Phone / الهاتف:</td>
                <td class="info-value" dir="ltr" style="text-align:right;">{{ $prescription->patient->phone ?? '—' }}</td>
            </tr>
            @endif
        </table>
    </div>

    {{-- DIAGNOSIS --}}
    @if($prescription->diagnosis)
    <div class="diagnosis-box">
        <div class="diagnosis-title">🩺 Diagnosis / التشخيص</div>
        <div class="diagnosis-text">{{ $prescription->diagnosis }}</div>
    </div>
    @endif

    {{-- MEDICATIONS --}}
    <div class="meds-section">
        <div class="section-title">💊 Prescribed Medications / الأدوية الموصوفة</div>
        <table class="meds-table">
            <thead>
                <tr>
                    <th style="width: 5%;">#</th>
                    <th style="width: 30%;">Drug / الدواء</th>
                    <th style="width: 18%;">Dose / الجرعة</th>
                    <th style="width: 22%;">Frequency / التكرار</th>
                    <th style="width: 15%;">Duration / المدة</th>
                    <th style="width: 10%;">Notes</th>
                </tr>
            </thead>
            <tbody>
                @foreach($prescription->medications as $index => $med)
                <tr>
                    <td style="text-align:center; color:#9ca3af; font-weight:bold;">{{ $index + 1 }}</td>
                    <td>
                        <div class="drug-name">{{ $med['name'] ?? '—' }}</div>
                        @if(!empty($med['instructions']))
                            <div class="drug-instructions">{{ $med['instructions'] }}</div>
                        @endif
                    </td>
                    <td><span class="med-badge">{{ $med['dose'] ?? '—' }}</span></td>
                    <td>{{ $med['frequency'] ?? '—' }}</td>
                    <td>{{ $med['duration'] ?? '—' }}</td>
                    <td>—</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    {{-- NOTES --}}
    @if($prescription->notes)
    <div class="notes-box">
        <div class="notes-title">📝 Additional Notes / ملاحظات إضافية</div>
        <div class="notes-text">{{ $prescription->notes }}</div>
    </div>
    @endif

    {{-- SIGNATURE --}}
    <div class="signature-section">
        <div class="sig-left">
            <div class="sig-box">
                <div class="sig-label">Doctor's Signature / توقيع الطبيب</div>
                <div class="sig-name">{{ $prescription->doctor?->full_name ?? '—' }}</div>
            </div>
        </div>
        <div class="sig-right">
            <div class="sig-box">
                <div class="sig-label">Stamp / الختم الرسمي</div>
            </div>
        </div>
    </div>

    {{-- FOOTER --}}
    <div class="footer">
        <div class="footer-brand">Rotary Dental Clinic — عيادة روتاري لطب الأسنان</div>
        <div>Prescription ID: {{ $prescription->id }} &nbsp;|&nbsp; Issued: {{ $prescription->created_at->format('Y-m-d H:i') }}</div>
        <div style="margin-top:4px;">This prescription is valid for 30 days from the date of issue — هذه الوصفة صالحة لمدة 30 يوماً من تاريخ الإصدار</div>
    </div>

</body>
</html>
