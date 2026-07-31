<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>تقرير المريض - {{ $patient->full_name }}</title>
    <style>
        body {
            font-size: 14px;
            color: #333;
            direction: rtl;
            text-align: right;
            margin: 0;
            padding: 0;
        }
        .header {
            text-align: center;
            border-bottom: 2px solid #1E40AF;
            padding-bottom: 10px;
            margin-bottom: 20px;
        }
        .header h1 {
            color: #1E40AF;
            margin: 0 0 5px 0;
            font-size: 24px;
        }
        .header p {
            margin: 0;
            color: #6B7280;
        }
        .section-title {
            background-color: #F3F4F6;
            color: #1F2937;
            padding: 8px 12px;
            font-size: 14px;
            font-weight: bold;
            margin-top: 20px;
            margin-bottom: 10px;
            border-radius: 4px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 15px;
        }
        th, td {
            padding: 8px;
            text-align: right;
            border-bottom: 1px solid #E5E7EB;
        }
        th {
            background-color: #F9FAFB;
            color: #4B5563;
            font-weight: bold;
        }
        .info-grid {
            width: 100%;
            margin-bottom: 20px;
        }
        .info-grid td {
            border: none;
            padding: 4px;
        }
        .info-label {
            font-weight: bold;
            color: #4B5563;
            width: 120px;
        }
        .footer {
            margin-top: 40px;
            text-align: center;
            font-size: 10px;
            color: #9CA3AF;
            border-top: 1px solid #E5E7EB;
            padding-top: 10px;
        }
    </style>
</head>
<body>

    <div class="header">
        <h1>Rotary Dental Clinic</h1>
        <p>التقرير الطبي الشامل للمريض</p>
        <p>تاريخ الإصدار: {{ now()->format('Y-m-d H:i') }}</p>
    </div>

    <div class="section-title">المعلومات الشخصية</div>
    <table class="info-grid">
        <tr>
            <td class="info-label">اسم المريض:</td>
            <td>{{ $patient->full_name }}</td>
            <td class="info-label">رقم الملف:</td>
            <td>{{ $patient->record_number }}</td>
        </tr>
        <tr>
            <td class="info-label">رقم الهاتف:</td>
            <td dir="ltr" style="text-align: right;">{{ $patient->phone }}</td>
            <td class="info-label">تاريخ الميلاد:</td>
            <td>{{ $patient->birth_date?->format('Y-m-d') ?? 'غير محدد' }}</td>
        </tr>
        <tr>
            <td class="info-label">زمرة الدم:</td>
            <td dir="ltr" style="text-align: right;">{{ $patient->blood_type?->value ?? 'غير محدد' }}</td>
            <td class="info-label">نوع الملف:</td>
            <td>{{ $patient->chart_preference?->value ?? 'غير محدد' }}</td>
        </tr>
    </table>

    @if($patient->sessions->count() > 0)
    <div class="section-title">سجل الجلسات العلاجية والإجراءات</div>
    @foreach($patient->sessions as $session)
        <table>
            <thead>
                <tr>
                    <th colspan="4" style="background-color: #DBEAFE; color: #1E3A8A;">
                        جلسة بتاريخ: {{ $session->started_at?->format('Y-m-d') ?? 'غير محدد' }} 
                        - الطبيب: {{ $session->doctor?->full_name ?? 'غير محدد' }}
                        - الحالة: {{ $session->status->getLabel() }}
                    </th>
                </tr>
                <tr>
                    <th>الإجراء</th>
                    <th>السن</th>
                    <th>ملاحظات</th>
                    <th>التكلفة</th>
                </tr>
            </thead>
            <tbody>
                @forelse($session->procedures as $procedure)
                    <tr>
                        <td>{{ $procedure->procType?->name ?? 'غير محدد' }}</td>
                        <td dir="ltr" style="text-align: right;">{{ $procedure->tooth?->internal_code ?? '-' }}</td>
                        <td>{{ $procedure->notes ?? '-' }}</td>
                        <td>{{ number_format($procedure->charged_amount_minor, 2) }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" style="text-align: center;">لا توجد إجراءات في هذه الجلسة</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
        @if($session->after_notes)
            <div style="font-size: 11px; margin-bottom: 15px; color: #4B5563;">
                <strong>ملاحظات الجلسة:</strong> {{ $session->after_notes }}
            </div>
        @endif
    @endforeach
    @endif

    @if($patient->transactions->count() > 0)
    <div class="section-title">السجل المالي (المدفوعات والمستحقات)</div>
    <table>
        <thead>
            <tr>
                <th>التاريخ</th>
                <th>النوع</th>
                <th>المصدر</th>
                <th>المبلغ</th>
                <th>المرجع</th>
            </tr>
        </thead>
        <tbody>
            @foreach($patient->transactions as $transaction)
                <tr>
                    <td>{{ $transaction->occurred_at->format('Y-m-d') }}</td>
                    <td>{{ $transaction->type->getLabel() }}</td>
                    <td>{{ $transaction->source_type->getLabel() }}</td>
                    <td>{{ number_format($transaction->amount_minor, 2) }}</td>
                    <td>{{ $transaction->reference ?? '-' }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
    @endif

    @if($patient->prescriptions->count() > 0)
    <div class="section-title" style="background-color: #dbeafe; color: #1e3a8a; border-right: 4px solid #1e40af;">
        💊 الوصفات الطبية
    </div>

    @foreach($patient->prescriptions as $prescription)
    <div style="margin-bottom: 24px; border: 1px solid #bfdbfe; border-radius: 8px; overflow: hidden;">

        {{-- Prescription Header --}}
        <div style="background: #eff6ff; padding: 10px 14px; border-bottom: 1px solid #bfdbfe;">
            <table style="margin: 0; border: none;">
                <tr>
                    <td style="border: none; padding: 2px 6px; font-weight: bold; color: #1e40af;">
                        📅 التاريخ: {{ $prescription->created_at->format('Y-m-d') }}
                    </td>
                    <td style="border: none; padding: 2px 6px; color: #374151;">
                        👨‍⚕️ الطبيب: {{ $prescription->doctor?->full_name ?? '—' }}
                    </td>
                    <td style="border: none; padding: 2px 6px; color: #374151;">
                        🆔 رقم الوصفة: {{ $prescription->id }}
                    </td>
                </tr>
            </table>
        </div>

        {{-- Diagnosis --}}
        @if($prescription->diagnosis)
        <div style="background: #fefce8; padding: 8px 14px; border-bottom: 1px solid #fde68a; font-size: 12px;">
            <strong style="color: #92400e;">🩺 التشخيص:</strong>
            <span style="color: #1a1a2e; margin-right: 6px;">{{ $prescription->diagnosis }}</span>
        </div>
        @endif

        {{-- Medications Table --}}
        @if(!empty($prescription->medications))
        <table style="margin: 0; border-radius: 0;">
            <thead>
                <tr>
                    <th style="background: #1e40af; color: white; width: 5%; text-align: center;">#</th>
                    <th style="background: #1e40af; color: white; width: 32%;">الدواء</th>
                    <th style="background: #1e40af; color: white; width: 18%;">الجرعة</th>
                    <th style="background: #1e40af; color: white; width: 22%;">التكرار</th>
                    <th style="background: #1e40af; color: white; width: 13%;">المدة</th>
                    <th style="background: #1e40af; color: white; width: 10%;">ملاحظات</th>
                </tr>
            </thead>
            <tbody>
                @foreach($prescription->medications as $index => $med)
                <tr style="{{ $index % 2 === 0 ? 'background:#ffffff;' : 'background:#f0f7ff;' }}">
                    <td style="text-align: center; color: #9ca3af; font-weight: bold;">{{ $index + 1 }}</td>
                    <td>
                        <strong style="color: #1e3a8a;">{{ $med['name'] ?? '—' }}</strong>
                        @if(!empty($med['instructions']))
                            <div style="font-size: 10px; color: #6b7280; font-style: italic; margin-top: 2px;">{{ $med['instructions'] }}</div>
                        @endif
                    </td>
                    <td>
                        <span style="background:#dbeafe; color:#1e40af; border-radius:4px; padding:2px 7px; font-size:11px; font-weight:bold;">
                            {{ $med['dose'] ?? '—' }}
                        </span>
                    </td>
                    <td style="font-size: 12px;">{{ $med['frequency'] ?? '—' }}</td>
                    <td style="font-size: 12px;">{{ $med['duration'] ?? '—' }}</td>
                    <td style="font-size: 11px; color: #6b7280;">—</td>
                </tr>
                @endforeach
            </tbody>
        </table>
        @endif

        {{-- Notes --}}
        @if($prescription->notes)
        <div style="background: #f9fafb; padding: 8px 14px; border-top: 1px dashed #d1d5db; font-size: 11px; color: #4b5563;">
            <strong>📝 ملاحظات:</strong> {{ $prescription->notes }}
        </div>
        @endif

    </div>
    @endforeach
    @endif

    <div class="footer">
        هذا التقرير تم إصداره آلياً من نظام Rotary Dental - جميع الحقوق محفوظة &copy; {{ date('Y') }}
    </div>

</body>
</html>
