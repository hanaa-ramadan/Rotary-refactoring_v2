<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Enums\DentitionType;
use App\Enums\AppointmentStatus;
use App\Models\Doctor;
use App\Models\Patient;
use App\Services\AppointmentBookingService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Validation\ValidationException;
use Tests\TestCase;

class AppointmentBookingTest extends TestCase
{
    use RefreshDatabase;

    public function test_complete_overlap_throws_validation_error(): void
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
            'status' => AppointmentStatus::Scheduled->value,
        ]);

        $this->expectException(ValidationException::class);
        $this->expectExceptionMessage('This doctor already has an overlapping appointment.');

        $service->book([
            'patient_id' => $patient->id,
            'doctor_id' => $doctor->id,
            'title' => 'Complete overlap',
            'starts_at' => '2026-05-01 09:00:00',
            'ends_at' => '2026-05-01 10:00:00',
            'status' => AppointmentStatus::Scheduled->value,
        ]);
    }

    public function test_partial_overlap_throws_validation_error(): void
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
            'status' => AppointmentStatus::Scheduled->value,
        ]);

        $this->expectException(ValidationException::class);
        $this->expectExceptionMessage('This doctor already has an overlapping appointment.');

        $service->book([
            'patient_id' => $patient->id,
            'doctor_id' => $doctor->id,
            'title' => 'Partial overlap start',
            'starts_at' => '2026-05-01 09:30:00',
            'ends_at' => '2026-05-01 10:30:00',
            'status' => AppointmentStatus::Scheduled->value,
        ]);
    }
}