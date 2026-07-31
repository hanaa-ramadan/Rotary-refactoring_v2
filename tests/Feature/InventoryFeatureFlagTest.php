<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Filament\Resources\Materials\MaterialResource;
use App\Models\Doctor;
use App\Models\Material;
use App\Models\MaterialUsage;
use App\Models\Patient;
use App\Models\PatientSession;
use App\Models\Procedure;
use App\Models\ProcType;
use App\Models\Tooth;
use App\Services\ConsumeInventoryService;
use App\Support\FeatureFlags;
use Database\Seeders\TeethSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class InventoryFeatureFlagTest extends TestCase
{
    use RefreshDatabase;

    public function test_material_resource_hides_and_inventory_consumption_stops_when_feature_is_disabled(): void
    {
        $this->seed(TeethSeeder::class);

        config(['app.features.inventory' => false]);
        $this->app->forgetInstance(FeatureFlags::class);
        $this->app->singleton(FeatureFlags::class, fn (): FeatureFlags => new FeatureFlags(false));

        $patient = Patient::create([
            'id' => (string) \Str::uuid(),
            'full_name' => 'Samar Ali',
            'chart_preference' => 'permanent',
        ]);
        $doctor = Doctor::create([
            'id' => (string) \Str::uuid(),
            'full_name' => 'Dr. Fadi',
        ]);
        $tooth = Tooth::query()->where('internal_code', 2)->firstOrFail();
        $procType = ProcType::create([
            'id' => (string) \Str::uuid(),
            'code' => 'FILL',
            'name' => 'Filling',
            'default_fee_minor' => 50,
            'is_active' => true,
        ]);
        $material = Material::create([
            'id' => (string) \Str::uuid(),
            'name' => 'Etchant',
            'unit' => 'ml',
            'current_quantity' => 12,
            'reorder_threshold' => 2,
            'is_active' => true,
        ]);
        $session = PatientSession::create([
            'id' => (string) \Str::uuid(),
            'patient_id' => $patient->id,
            'doctor_id' => $doctor->id,
            'status' => 'draft',
        ]);
        $procedure = Procedure::create([
            'id' => (string) \Str::uuid(),
            'patient_session_id' => $session->id,
            'proc_type_id' => $procType->id,
            'tooth_id' => $tooth->id,
            'default_fee_minor' => 50,
            'charged_amount_minor' => 50,
        ]);

        MaterialUsage::create([
            'id' => (string) \Str::uuid(),
            'procedure_id' => $procedure->id,
            'material_id' => $material->id,
            'quantity' => 2,
        ]);

        app(ConsumeInventoryService::class)->consumeForSession($session);
        $material->refresh();

        $this->assertFalse(MaterialResource::shouldRegisterNavigation());
        $this->assertEquals(12, $material->current_quantity);
    }
}