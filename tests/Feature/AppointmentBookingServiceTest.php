<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Enums\DentitionType;
use App\Models\Doctor;
use App\Models\Patient;
use App\Services\AppointmentBookingService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Validation\ValidationException;
use Tests\TestCase;

class AppointmentBookingServiceTest extends TestCase
{
    use RefreshDatabase;

    public function test_doctor_schedule_overlap_is_rejected(): void
    {
        $doctor = Doctor::create([
            'id' => (string) \Str::uuid(),
            'full_name' => 'Dr. Rana',
        ]);
        $patient = Patient::create([
            'id' => (string) \Str::uuid(),
            'full_name' => 'Ahmad Saleh',
            'chart_preference' => DentitionType::Permanent,
        ]);

        $service = app(AppointmentBookingService::class);

        $service->book([
            'patient_id' => $patient->id,
            'doctor_id' => $doctor->id,
            'title' => 'Initial consultation',
            'starts_at' => '2026-05-01 09:00:00',
            'ends_at' => '2026-05-01 10:00:00',
            'status' => 'scheduled',
        ]);

        $this->expectException(ValidationException::class);

        $service->book([
            'patient_id' => $patient->id,
            'doctor_id' => $doctor->id,
            'title' => 'Overlapping visit',
            'starts_at' => '2026-05-01 09:30:00',
            'ends_at' => '2026-05-01 10:30:00',
            'status' => 'scheduled',
        ]);
    }
}