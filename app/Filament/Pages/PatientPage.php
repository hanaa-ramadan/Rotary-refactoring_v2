<?php

namespace App\Filament\Pages;

use App\Models\Patient;
use BackedEnum;
use Filament\Pages\Page;
use UnitEnum;

use App\Models\ProcType;
use App\Models\Doctor;
use App\Models\Procedure;
use App\Models\Tooth;
use App\Enums\ToothStatus;
use Filament\Actions\Action;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;

class PatientPage extends Page
{
    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-user-circle';

    protected string $view = 'filament.pages.patient-page';

    protected static ?string $title = '';

    public function getHeading(): string|\Illuminate\Contracts\Support\Htmlable
    {
        return new \Illuminate\Support\HtmlString('
            <style>
                .fi-header { justify-content: center !important; }
                .fi-header-heading { width: 100% !important; text-align: center !important; }
            </style>
            <div style="text-align: center; font-family: \'Cairo\', sans-serif; font-size: 36px; font-weight: 900; color: #ffffff; text-shadow: 0 4px 15px rgba(29, 99, 184, 0.6); margin-bottom: 10px; margin-top: 10px; display: block; width: 100%;">
                الملف الطبي الذكي للمريض
            </div>
        ');
    }

    protected static ?string $navigationLabel = 'ملفات المرضى';

    protected static string|UnitEnum|null $navigationGroup = 'Staff';

    public ?string $patientId = null;

    public ?array $patient = null;

    public array $toothRecords = [];

    public array $appointments = [];

    public int $selectedToothId = 25;

    public string $formStatus = 'healthy';

    public string $formNotes = '';
    public ?string $selectedPatientId = null;

    public array $patientOptions = [];

    public string $activeTab = 'all';

    public string $search = '';

    public function mount(): void
    {
        $this->patientId = request()->query('patient');
        $this->selectedPatientId = $this->patientId ?: null;
        $this->patientOptions = Patient::query()
            ->orderBy('full_name')
            ->pluck('full_name', 'id')
            ->toArray();
        $this->loadPatient();
    }

    public function updatedSelectedPatientId($value): void
    {
        if ($value) {
            $this->redirect(self::getUrl(['patient' => $value]));
        }
    }

    public function selectTooth(int $id): void
    {
        $this->selectedToothId = $id;
        $record = $this->toothRecords[$id] ?? [];
        $this->formStatus = $record['status'] ?? 'healthy';
        $this->formNotes = $record['notes'] ?? '';
    }

    public function saveToothDetails(): void
    {
        $this->toothRecords[$this->selectedToothId] = [
            'status' => $this->formStatus,
            'notes' => $this->formNotes,
        ];

        if ($this->patientId) {
            $patient = Patient::find($this->patientId);
            if ($patient) {
                $statusMap = [
                    'healthy' => ToothStatus::Present,
                    'caries' => ToothStatus::Carious,
                    'implantation' => ToothStatus::Restored,
                    'periodontitis' => ToothStatus::Present,
                    'gingivitis' => ToothStatus::Present,
                    'surgery' => ToothStatus::Present,
                    'periostitis' => ToothStatus::Present,
                    'removal' => ToothStatus::Extracted,
                ];
                
                $dbStatus = $statusMap[$this->formStatus] ?? ToothStatus::Present;

                $patient->teeth()->updateOrCreate(
                    ['tooth_id' => $this->selectedToothId],
                    [
                        'status' => $dbStatus,
                        'notes' => $this->formNotes,
                    ]
                );

                \Filament\Notifications\Notification::make()
                    ->title('تم حفظ حالة السن بنجاح')
                    ->success()
                    ->send();
            }
        }
    }

    public function startSessionAction(): Action
    {
        return Action::make('startSession')
            ->label('بدء جلسة علاجية جديدة')
            ->action(function () {
                if (!$this->patientId) {
                    \Filament\Notifications\Notification::make()
                        ->title('يرجى اختيار مريض أولاً')
                        ->danger()
                        ->send();
                    return;
                }

                $doctorId = Doctor::query()->where('user_id', \Illuminate\Support\Facades\Auth::id())->first()?->id ?? Doctor::first()?->id;

                $session = Patient::find($this->patientId)->sessions()->create([
                    'doctor_id' => $doctorId,
                    'status' => \App\Enums\SessionStatus::Draft,
                    'started_at' => now(),
                ]);

                \Filament\Notifications\Notification::make()
                    ->title('تم بدء جلسة علاجية جديدة بنجاح رقم #' . $session->id)
                    ->success()
                    ->send();
            });
    }

    public function createProcedureAction(): Action
    {
        return Action::make('createProcedure')
            ->label('تسجيل إجراء علاجي للسن')
            ->modalHeading(fn (array $arguments) => 'إضافة إجراء علاجي للسن رقم ' . (Tooth::find($arguments['toothId'] ?? null)?->internal_code ?? ''))
            ->form([
                Select::make('patient_session_id')
                    ->label('الجلسة العلاجية النشطة')
                    ->options(fn () => Patient::find($this->patientId)?->sessions()->where('status', \App\Enums\SessionStatus::Draft)->latest()->pluck('id', 'id')->toArray())
                    ->placeholder('اختر جلسة علاجية')
                    ->required(),
                Select::make('proc_type_id')
                    ->label('نوع الإجراء العلاجي')
                    ->options(fn () => ProcType::query()->where('is_active', true)->pluck('name', 'id')->toArray())
                    ->searchable()
                    ->preload()
                    ->required()
                    ->reactive()
                    ->afterStateUpdated(fn ($state, callable $set) => 
                        $set('charged_amount', number_format((ProcType::find($state)?->default_fee_minor ?? 0) / 100, 2))
                    ),
                TextInput::make('charged_amount')
                    ->label('المبلغ المحتسب (بالعملة) - اختياري')
                    ->numeric(),
                Textarea::make('notes')
                    ->label('سجل الملاحظات والإجراء السريري (اختياري)')
                    ->rows(3),
            ])
            ->action(function (array $data, array $arguments) {
                $toothId = $arguments['toothId'] ?? null;
                $activeDoctorId = Doctor::query()->where('user_id', \Illuminate\Support\Facades\Auth::id())->first()?->id ?? Doctor::first()?->id;

                $procType = ProcType::find($data['proc_type_id']);
                $defaultFeeMinor = $procType?->default_fee_minor ?? 0;

                // Fallback to default fee if charged amount is not specified
                $chargedAmountMinor = isset($data['charged_amount']) && $data['charged_amount'] !== ''
                    ? (int) (floatval($data['charged_amount']) * 100)
                    : $defaultFeeMinor;

                Procedure::create([
                    'patient_session_id' => $data['patient_session_id'],
                    'proc_type_id' => $data['proc_type_id'],
                    'tooth_id' => $toothId,
                    'doctor_id' => $activeDoctorId,
                    'notes' => $data['notes'] ?? null,
                    'charged_amount_minor' => $chargedAmountMinor,
                    'default_fee_minor' => $defaultFeeMinor,
                    'performed_at' => now(),
                ]);

                \Filament\Notifications\Notification::make()
                    ->title('تم تسجيل الإجراء العلاجي بنجاح')
                    ->success()
                    ->send();
            });
    }

    public function getMorphology(int $code): string
    {
        $molars = [1, 2, 3, 14, 15, 16, 17, 18, 19, 30, 31, 32];
        $premolars = [4, 5, 12, 13, 20, 21, 28, 29];
        $canines = [6, 11, 22, 27];

        if (in_array($code, $molars, true)) return 'molar';
        if (in_array($code, $premolars, true)) return 'premolar';
        if (in_array($code, $canines, true)) return 'canine';
        return 'incisor';
    }

    public function getCircularCoordinates(int $toothId): array
    {
        $angle = ($toothId - 1) * 11.25;
        $radius = 120;
        $isUpper = $toothId <= 16;
        $startAngle = $isUpper ? 180 : 0;
        $rad = deg2rad($startAngle + $angle);
        return [
            'x' => round(200 + $radius * cos($rad), 1),
            'y' => round(200 + $radius * sin($rad), 1),
        ];
    }

    protected function loadPatient(): void
    {
        if (! $this->patientId) {
            $this->patient = [
                'fullName' => '', 'recordNumber' => '', 'age' => '', 
                'bloodType' => '', 'insurance' => '', 'gender' => '', 
                'balance' => 0, 'phone' => '', 'email' => '', 
                'secondaryPhone' => '', 'address' => '', 'notes' => ''
            ];
            $this->appointments = [];
            $this->initToothRecords();
            return;
        }

        $model = Patient::query()->find($this->patientId);

        if (! $model) {
            $this->patient = [
                'fullName' => '', 'recordNumber' => '', 'age' => '', 
                'bloodType' => '', 'insurance' => '', 'gender' => '', 
                'balance' => 0, 'phone' => '', 'email' => '', 
                'secondaryPhone' => '', 'address' => '', 'notes' => ''
            ];
            $this->appointments = [];
            $this->initToothRecords();
            return;
        }

        $this->patient = [
            'id' => $model->id,
            'fullName' => $model->full_name,
            'recordNumber' => $model->record_number,
            'age' => $model->birth_date?->age,
            'birthDate' => $model->birth_date?->format('Y-m-d'),
            'bloodType' => $model->blood_type,
            'insurance' => $model->insurance,
            'gender' => $model->gender,
            'balance' => $model->ledger_balance_minor,
            'phone' => $model->phone,
            'email' => $model->email,
            'secondaryPhone' => $model->secondary_phone,
            'address' => $model->address,
            'notes' => $model->notes,
        ];

        // Load appointments
        $statusLabels = [
            'scheduled' => 'مجدول',
            'confirmed' => 'مؤكد',
            'completed' => 'مكتمل',
            'cancelled' => 'ملغى',
            'no_show' => 'لم يحضر',
        ];

        $this->appointments = $model->appointments()
            ->with('doctor')
            ->orderBy('starts_at', 'desc')
            ->get()
            ->map(fn ($app) => [
                'id' => $app->id,
                'title' => $app->title,
                'starts_at' => $app->starts_at?->format('Y-m-d H:i'),
                'date' => $app->starts_at?->format('Y-m-d'),
                'day_name' => $app->starts_at?->locale('ar')->isoFormat('dddd') ?? '',
                'formatted_date' => $app->starts_at?->format('d/m/Y'),
                'time' => $app->starts_at?->format('H:i'),
                'doctor_name' => $app->doctor?->full_name ?? 'غير محدد',
                'status' => $app->status->value,
                'status_label' => $statusLabels[$app->status->value] ?? $app->status->value,
                'notes' => $app->notes,
            ])
            ->toArray();

        $this->initToothRecords();

        foreach ($model->teeth()->get()->keyBy('tooth_id') as $toothId => $pt) {
            if (isset($this->toothRecords[$toothId])) {
                $this->toothRecords[$toothId]['status'] = $pt->status->value ?? 'healthy';
                $this->toothRecords[$toothId]['notes'] = $pt->notes ?? '';
            }
        }
    }

    protected function initToothRecords(): void
    {
        $this->toothRecords = [];
        for ($i = 1; $i <= 32; $i++) {
            $this->toothRecords[$i] = ['status' => 'healthy', 'notes' => ''];
        }
    }
}
