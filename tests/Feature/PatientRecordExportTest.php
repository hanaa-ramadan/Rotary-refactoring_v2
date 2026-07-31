<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Enums\DentitionType;
use App\Models\Doctor;
use App\Models\Patient;
use App\Models\PatientSession;
use App\Models\Procedure;
use App\Models\ProcType;
use App\Models\SessionAttachment;
use App\Models\Tooth;
use App\Services\ExportPatientRecordService;
use Database\Seeders\SystemSettingSeeder;
use Database\Seeders\TeethSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;
use ZipArchive;

class PatientRecordExportTest extends TestCase
{
    use RefreshDatabase;

    public function test_patient_export_contains_manifest_and_attachment_files(): void
    {
        $this->seed([
            SystemSettingSeeder::class,
            TeethSeeder::class,
        ]);

        Storage::fake('xrays');
        Storage::fake('exports');

        $patient = Patient::create([
            'id' => (string) \Str::uuid(),
            'full_name' => 'Mona Youssef',
            'chart_preference' => DentitionType::Permanent,
        ]);
        $doctor = Doctor::create([
            'id' => (string) \Str::uuid(),
            'full_name' => 'Dr. Noor',
        ]);
        $session = PatientSession::create([
            'id' => (string) \Str::uuid(),
            'patient_id' => $patient->id,
            'doctor_id' => $doctor->id,
            'status' => 'draft',
        ]);
        $tooth = Tooth::query()->where('internal_code', 1)->firstOrFail();
        $procType = ProcType::create([
            'id' => (string) \Str::uuid(),
            'code' => 'EXAM',
            'name' => 'Exam',
            'default_fee_minor' => 25,
            'is_active' => true,
        ]);

        Storage::disk('xrays')->put('patients/'.$patient->id.'/sessions/'.$session->id.'/xray-a.png', 'binary-image-content');

        SessionAttachment::create([
            'id' => (string) \Str::uuid(),
            'patient_session_id' => $session->id,
            'disk' => 'xrays',
            'path' => 'patients/'.$patient->id.'/sessions/'.$session->id.'/xray-a.png',
            'original_name' => 'xray-a.png',
            'mime_type' => 'image/png',
            'size_bytes' => strlen('binary-image-content'),
            'sha256' => hash('sha256', 'binary-image-content'),
            'sort_order' => 0,
        ]);
        Procedure::create([
            'id' => (string) \Str::uuid(),
            'patient_session_id' => $session->id,
            'proc_type_id' => $procType->id,
            'tooth_id' => $tooth->id,
            'default_fee_minor' => 25,
            'charged_amount_minor' => 25,
        ]);

        $zipPath = app(ExportPatientRecordService::class)->export($patient);

        $this->assertFileExists($zipPath);

        $archive = new ZipArchive;
        $archive->open($zipPath);

        $this->assertNotFalse($archive->locateName('manifest.json'));
        $this->assertNotFalse($archive->locateName('attachments/session-'.$session->id.'/xray-a.png'));
        $manifest = json_decode((string) $archive->getFromName('manifest.json'), true, 512, JSON_THROW_ON_ERROR);

        $archive->close();

        $this->assertSame('fdi', $manifest['numbering_system']);
        $this->assertSame('11', $manifest['patient']['sessions'][0]['procedures'][0]['tooth_label']);
        $this->assertSame('1', $manifest['patient']['sessions'][0]['procedures'][0]['tooth_secondary_label']);
    }
}