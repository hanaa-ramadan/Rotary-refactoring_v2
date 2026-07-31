<?php

declare(strict_types=1);

namespace App\Filament\Pages;

use App\Models\Patient;
use App\Models\Doctor;
use App\Models\Appointment;
use App\Models\Transaction;
use App\Enums\AppointmentStatus;
use BackedEnum;
use Carbon\Carbon;
use Filament\Pages\Dashboard as BaseDashboard;

class Dashboard extends BaseDashboard
{
    protected string $view = 'filament.pages.dashboard';

    protected static ?string $title = 'لوحة التحكم';
    protected static ?string $navigationLabel = 'لوحة التحكم';
    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-home';

    public function getHeading(): string|\Illuminate\Contracts\Support\Htmlable
    {
        return new \Illuminate\Support\HtmlString('');
    }

    public function getWidgets(): array { return []; }
    public function getColumns(): int|array { return 1; }

    protected function getViewData(): array
    {
        $now = Carbon::now();

        // ─── 1. Latest Patient ───────────────────────────────────────
        $latestPatient = Patient::latest()->first();
        if (!$latestPatient) {
            $latestPatient = new Patient();
            $latestPatient->id            = 'mock-patient-uuid';
            $latestPatient->full_name     = 'سارة جونسون';
            $latestPatient->record_number = 'PT-2025-C647';
            $latestPatient->phone         = '+1 (555) 123-4567';
            $latestPatient->email         = 'sarah.johnson@email.com';
            $latestPatient->birth_date    = Carbon::parse('1995-04-12');
            $latestPatient->address       = 'الرياض، المملكة العربية السعودية';
        }

        // ─── 2. Doctor's Notes ───────────────────────────────────────
        $doctorNotes = [];
        if ($latestPatient->id !== 'mock-patient-uuid') {
            try {
                foreach ($latestPatient->sessions()->with('doctor')
                    ->where(fn($q) => $q->whereNotNull('after_notes')->orWhereNotNull('before_notes'))
                    ->latest()->limit(3)->get() as $s) {
                    $doctorNotes[] = [
                        'doctor_name' => $s->doctor?->full_name ?? 'طبيب',
                        'specialty'   => $s->doctor?->specialty ?? 'طبيب معالج',
                        'note'        => $s->after_notes ?? $s->before_notes,
                    ];
                }
            } catch (\Exception) {}
        }
        if (empty($doctorNotes)) {
            $doctorNotes = [
                ['doctor_name' => 'د. مايكل',  'specialty' => 'أخصائي تقويم الأسنان',      'note' => 'أبلغ المريض عن حساسية خفيفة بعد ضبط السلك. تم تعديل المشبك ووصف فلورايد موضعي.'],
                ['doctor_name' => 'د. صوفيا',  'specialty' => 'أخصائية أمراض اللثة',       'note' => 'تم إكمال جلسة تنظيف اللثة السنوية بنجاح. اللثة في حالة صحية ممتازة مع تراجع بسيط للرواسب.'],
                ['doctor_name' => 'د. برات',   'specialty' => 'جراحة الفم والأسنان (DDS)', 'note' => 'حشوة كمبوزيت مستقرة للسن 36. إطباق سليم تماماً ولا أعراض تسوس متكررة.'],
            ];
        }

        // ─── 3. Billing & Financials ─────────────────────────────────
        $totalChargesMinor = 0;
        $totalPaidMinor    = 0;
        $lastPaymentDate   = null;
        $transactionsList  = [];

        if ($latestPatient->id !== 'mock-patient-uuid') {
            try {
                $totalChargesMinor = (int) $latestPatient->transactions()->where('type', 'debit')->sum('amount_minor');
                $totalPaidMinor    = (int) $latestPatient->transactions()->where('type', 'credit')->sum('amount_minor');
                $lastPaymentTx     = $latestPatient->transactions()->where('type', 'credit')->latest('occurred_at')->first();
                $lastPaymentDate   = $lastPaymentTx?->occurred_at?->format('Y-m-d');
                $runningBalance    = $totalChargesMinor - $totalPaidMinor;
                foreach ($latestPatient->transactions()->orderBy('occurred_at', 'desc')->limit(8)->get() as $tx) {
                    $charge  = $tx->type->value === 'debit'  ? ($tx->amount_minor / 100) : 0;
                    $payment = $tx->type->value === 'credit' ? ($tx->amount_minor / 100) : 0;
                    $transactionsList[] = [
                        'date'        => $tx->occurred_at->format('Y-m-d'),
                        'description' => $tx->notes ?? 'إجراء سني عام',
                        'charge'      => $charge  > 0 ? '$' . number_format($charge, 2)  : '-',
                        'payment'     => $payment > 0 ? '$' . number_format($payment, 2) : '-',
                        'balance'     => '$' . number_format($runningBalance / 100, 2),
                        'method'      => $tx->source_type?->value ?? 'مدى',
                        'status'      => 'معتمد',
                    ];
                }
            } catch (\Exception) {}
        }

        if (empty($transactionsList)) {
            $totalChargesMinor = 285000;
            $totalPaidMinor    = 228000;
            $lastPaymentDate   = '2026-06-10';
            $transactionsList  = [
                ['date' => '2026-06-12', 'description' => 'زيارة طارئة - ألم أسنان وعلاج عصب',         'charge' => '$150.00',    'payment' => '-',         'balance' => '$570.00', 'method' => 'نقدًا',       'status' => 'معتمد'],
                ['date' => '2026-06-10', 'description' => 'دفعة جزئية تحت الحساب',                      'charge' => '-',          'payment' => '$500.00',   'balance' => '$420.00', 'method' => 'بطاقة مدى',  'status' => 'معتمد'],
                ['date' => '2026-06-05', 'description' => 'تنظيف اللثة وإزالة الرواسب الكلسية',         'charge' => '$250.00',    'payment' => '-',         'balance' => '$920.00', 'method' => 'نقدًا',       'status' => 'معتمد'],
                ['date' => '2026-05-28', 'description' => 'حشوة تجميلية كمبوزيت للسن 36',               'charge' => '$450.00',    'payment' => '-',         'balance' => '$670.00', 'method' => 'فيزا',        'status' => 'معتمد'],
                ['date' => '2026-05-20', 'description' => 'دفعة معتمدة من شركة التأمين',                'charge' => '-',          'payment' => '$1,000.00', 'balance' => '$220.00', 'method' => 'تحويل بنكي', 'status' => 'معتمد'],
            ];
        }

        $totalCharges         = $totalChargesMinor / 100;
        $totalPaid            = $totalPaidMinor    / 100;
        $outstandingBalance   = $totalCharges - $totalPaid;
        $paymentCompletionPct = $totalCharges > 0 ? round(($totalPaid / $totalCharges) * 100) : 100;

        // ─── 4. Monthly Billing Chart ────────────────────────────────
        $chartData = [
            ['month' => 'Jan', 'charges' => 800,  'payments' => 800],
            ['month' => 'Feb', 'charges' => 400,  'payments' => 400],
            ['month' => 'Mar', 'charges' => 1200, 'payments' => 1000],
            ['month' => 'Apr', 'charges' => 300,  'payments' => 300],
            ['month' => 'May', 'charges' => 900,  'payments' => 600],
            ['month' => 'Jun', 'charges' => 500,  'payments' => 500],
            ['month' => 'Jul', 'charges' => 1100, 'payments' => 900],
            ['month' => 'Aug', 'charges' => 1500, 'payments' => 1200],
        ];

        // ─── 5. Calendar ─────────────────────────────────────────────
        $calYear        = $now->year;
        $calMonth       = $now->month;
        $calMonthName   = $now->locale('ar')->monthName;
        $calDayOfWeek   = Carbon::create($calYear, $calMonth, 1)->dayOfWeek; // 0=Sun
        $calDaysInMonth = $now->daysInMonth;
        $calToday       = $now->day;

        $apptDatesThisMonth = [];
        try {
            $apptDatesThisMonth = Appointment::query()
                ->whereBetween('starts_at', [$now->copy()->startOfMonth(), $now->copy()->endOfMonth()])
                ->pluck('starts_at')
                ->map(fn($d) => (int) $d->format('j'))
                ->unique()->values()->toArray();
        } catch (\Exception) {}
        if (empty($apptDatesThisMonth)) {
            $apptDatesThisMonth = [3, 7, 12, 15, 20, 24, 28];
        }

        // ─── 6. Appointments List ────────────────────────────────────
        // Doctor photo pool (Unsplash medical portraits via picsum with face seeds)
        $doctorPhotos = [
            'Michael' => 'https://images.unsplash.com/photo-1612349317150-e413f6a5b16d?w=80&h=80&fit=crop&crop=face',
            'Sofia'   => 'https://images.unsplash.com/photo-1559839734-2b71ea197ec2?w=80&h=80&fit=crop&crop=face',
            'Pratt'   => 'https://images.unsplash.com/photo-1622253692010-333f2da6031d?w=80&h=80&fit=crop&crop=face',
            'Reem'    => 'https://images.unsplash.com/photo-1594824476967-48c8b964273f?w=80&h=80&fit=crop&crop=face',
        ];

        $appointmentsList = [];
        try {
            foreach (Appointment::query()->with(['doctor', 'patient'])
                ->where('starts_at', '>=', $now->copy()->startOfDay())
                ->orderBy('starts_at')->limit(4)->get() as $a) {
                $seed = $a->doctor?->full_name ?? 'Dr';
                $photoKey = collect(array_keys($doctorPhotos))->first(fn($k) => str_contains($seed, $k));
                $appointmentsList[] = [
                    'doctor_name'  => $a->doctor?->full_name ?? 'طبيب',
                    'specialty'    => $a->doctor?->specialty ?? 'طب عام',
                    'patient_name' => $a->patient?->full_name ?? 'مريض',
                    'time_from'    => $a->starts_at->format('h:i A'),
                    'time_to'      => $a->ends_at?->format('h:i A') ?? $a->starts_at->copy()->addHour()->format('h:i A'),
                    'status'       => $a->status->value,
                    'photo'        => $photoKey ? $doctorPhotos[$photoKey] : $doctorPhotos['Reem'],
                    'initials'     => mb_substr($a->doctor?->full_name ?? 'د', 3, 1) ?: 'د',
                ];
            }
        } catch (\Exception) {}

        if (empty($appointmentsList)) {
            $appointmentsList = [
                ['doctor_name' => 'د. مايكل سامي',  'specialty' => 'أخصائي تقويم الأسنان',  'patient_name' => 'سارة جونسون',  'time_from' => '09:00 AM', 'time_to' => '09:40 AM', 'status' => 'scheduled', 'photo' => $doctorPhotos['Michael'], 'initials' => 'م'],
                ['doctor_name' => 'د. صوفيا ريم',   'specialty' => 'أخصائية أمراض اللثة',   'patient_name' => 'فيصل العمر',   'time_from' => '10:30 AM', 'time_to' => '11:10 AM', 'status' => 'scheduled', 'photo' => $doctorPhotos['Sofia'],   'initials' => 'ص'],
                ['doctor_name' => 'د. برات كومار',  'specialty' => 'جراحة الفم (DDS)',      'patient_name' => 'ليلى النعيمي', 'time_from' => '12:00 PM', 'time_to' => '12:30 PM', 'status' => 'scheduled', 'photo' => $doctorPhotos['Pratt'],   'initials' => 'ب'],
                ['doctor_name' => 'د. ريم الحسيني', 'specialty' => 'طب الأسنان العام',       'patient_name' => 'أحمد ماجد',    'time_from' => '02:00 PM', 'time_to' => '02:45 PM', 'status' => 'scheduled', 'photo' => $doctorPhotos['Reem'],    'initials' => 'ر'],
            ];
        }

        return [
            'latestPatient'        => $latestPatient,
            'doctorNotes'          => $doctorNotes,
            'totalCharges'         => '$' . number_format($totalCharges, 2),
            'totalPaid'            => '$' . number_format($totalPaid, 2),
            'outstandingBalance'   => '$' . number_format($outstandingBalance, 2),
            'lastPaymentDate'      => $lastPaymentDate ?? '-',
            'paymentCompletionPct' => $paymentCompletionPct,
            'transactionsList'     => $transactionsList,
            'chartData'            => $chartData,
            'calYear'              => $calYear,
            'calMonth'             => $calMonth,
            'calMonthName'         => $calMonthName,
            'calDayOfWeek'         => $calDayOfWeek,
            'calDaysInMonth'       => $calDaysInMonth,
            'calToday'             => $calToday,
            'apptDatesThisMonth'   => $apptDatesThisMonth,
            'appointmentsList'     => $appointmentsList,
        ];
    }
}
