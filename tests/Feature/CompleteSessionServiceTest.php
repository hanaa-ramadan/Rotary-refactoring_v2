<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Enums\DentitionType;
use App\Enums\SessionStatus;
use App\Models\Doctor;
use App\Models\Material;
use App\Models\MaterialUsage;
use App\Models\Patient;
use App\Models\PatientSession;
use App\Models\Procedure;
use App\Models\ProcType;
use App\Models\Tooth;
use App\Services\CompleteSessionService;
use Database\Seeders\TeethSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CompleteSessionServiceTest extends TestCase
{
    use RefreshDatabase;

    public function test_completing_a_session_posts_ledger_entries_and_consumes_inventory(): void
    {
        $this->seed(TeethSeeder::class);

        $patient = Patient::create([
            'id' => (string) \Str::uuid(),
            'full_name' => 'Lina Ahmad',
            'chart_preference' => DentitionType::Permanent,
        ]);
        $doctor = Doctor::create([
            'id' => (string) \Str::uuid(),
            'full_name' => 'Dr. Kareem',
        ]);
        $tooth = Tooth::query()->where('internal_code', 1)->firstOrFail();
        $procType = ProcType::create([
            'id' => (string) \Str::uuid(),
            'code' => 'RCT',
            'name' => 'Root canal',
            'default_fee_minor' => 125,
            'is_active' => true,
        ]);
        $material = Material::create([
            'id' => (string) \Str::uuid(),
            'name' => 'Composite',
            'unit' => 'g',
            'current_quantity' => 10,
            'reorder_threshold' => 2,
            'is_active' => true,
        ]);

        $session = PatientSession::create([
            'id' => (string) \Str::uuid(),
            'patient_id' => $patient->id,
            'doctor_id' => $doctor->id,
            'status' => SessionStatus::Draft,
        ]);

        $procedure = Procedure::create([
            'id' => (string) \Str::uuid(),
            'patient_session_id' => $session->id,
            'proc_type_id' => $procType->id,
            'tooth_id' => $tooth->id,
            'doctor_id' => $doctor->id,
            'default_fee_minor' => 125,
            'charged_amount_minor' => 135,
        ]);

        MaterialUsage::create([
            'id' => (string) \Str::uuid(),
            'procedure_id' => $procedure->id,
            'material_id' => $material->id,
            'quantity' => 1.5,
        ]);

        app(CompleteSessionService::class)->complete($session);

        $session->refresh();
        $material->refresh();

        $this->assertSame(SessionStatus::Completed, $session->status);
        $this->assertDatabaseHas('transactions', [
            'patient_id' => $patient->id,
            'patient_session_id' => $session->id,
            'source_id' => null,
            'amount_minor' => 135,
            'type' => 'debit',
        ]);
        $this->assertEquals(8.5, $material->current_quantity);
        $this->assertDatabaseCount('material_usages', 1);
        $this->assertDatabaseHas('material_usages', [
            'procedure_id' => $procedure->id,
            'material_id' => $material->id,
        ]);
    }
}