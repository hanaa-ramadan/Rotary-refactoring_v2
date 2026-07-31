<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\Patient;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;
use ZipArchive;

class ExportPatientRecordService
{
    public function __construct(
        private readonly ToothNamingService $toothNaming,
    ) {}

    public function export(Patient $patient): string
    {
        $patient->loadMissing([
            'appointments.doctor',
            'sessions.attachments',
            'sessions.doctor',
            'sessions.procedures.procType',
            'sessions.procedures.tooth',
            'sessions.procedures.materialUsages.material',
            'teeth.tooth',
            'transactions',
        ]);

        $disk = Storage::disk('exports');
        $timestamp = now()->format('Ymd_His');
        $workingRelativePath = sprintf('tmp/patients/%s/%s', $patient->id, $timestamp);
        $workingPath = $disk->path($workingRelativePath);
        $zipRelativePath = sprintf('patients/%s/patient-%s-export-%s.zip', $patient->id, $patient->id, $timestamp);
        $zipPath = $disk->path($zipRelativePath);

        File::ensureDirectoryExists($workingPath);
        File::ensureDirectoryExists(dirname($zipPath));

        $manifest = [
            'application' => config('app.name'),
            'exported_at' => now()->toIso8601String(),
            'numbering_system' => $this->toothNaming->system()->value,
            'patient' => [
                'id' => $patient->id,
                'full_name' => $patient->full_name,
                'record_number' => $patient->record_number,
                'chart_preference' => $patient->chart_preference?->value,
                'appointments' => $patient->appointments->map(fn ($appointment): array => [
                    'id' => $appointment->id,
                    'title' => $appointment->title,
                    'doctor' => $appointment->doctor?->full_name,
                    'starts_at' => $appointment->starts_at?->toIso8601String(),
                    'ends_at' => $appointment->ends_at?->toIso8601String(),
                    'status' => $appointment->status->value,
                    'notes' => $appointment->notes,
                ])->all(),
                'sessions' => $patient->sessions->map(fn ($session): array => [
                    'id' => $session->id,
                    'doctor' => $session->doctor?->full_name,
                    'status' => $session->status->value,
                    'scheduled_for' => $session->scheduled_for?->toIso8601String(),
                    'started_at' => $session->started_at?->toIso8601String(),
                    'completed_at' => $session->completed_at?->toIso8601String(),
                    'before_notes' => $session->before_notes,
                    'after_notes' => $session->after_notes,
                    'attachments' => $session->attachments->map(fn ($attachment): array => [
                        'id' => $attachment->id,
                        'disk' => $attachment->disk,
                        'path' => $attachment->path,
                        'original_name' => $attachment->original_name,
                        'mime_type' => $attachment->mime_type,
                        'size_bytes' => $attachment->size_bytes,
                    ])->all(),
                    'procedures' => $session->procedures->map(fn ($procedure): array => [
                        'id' => $procedure->id,
                        'procedure_type' => $procedure->procType?->name,
                        'tooth_internal_code' => $procedure->tooth?->internal_code,
                        'tooth_label' => $procedure->tooth ? $this->toothNaming->label($procedure->tooth) : null,
                        'tooth_secondary_label' => $procedure->tooth ? $this->toothNaming->secondaryLabel($procedure->tooth) : null,
                        'charged_amount_minor' => $procedure->charged_amount_minor,
                        'performed_at' => $procedure->performed_at?->toIso8601String(),
                        'notes' => $procedure->notes,
                    ])->all(),
                ])->all(),
                'tooth_states' => $patient->teeth->map(fn ($patientTooth): array => [
                    'tooth_internal_code' => $patientTooth->tooth?->internal_code,
                    'tooth_label' => $patientTooth->tooth ? $this->toothNaming->label($patientTooth->tooth) : null,
                    'tooth_secondary_label' => $patientTooth->tooth ? $this->toothNaming->secondaryLabel($patientTooth->tooth) : null,
                    'status' => $patientTooth->status->value,
                    'notes' => $patientTooth->notes,
                ])->all(),
                'transactions' => $patient->transactions->map(fn ($transaction): array => [
                    'id' => $transaction->id,
                    'type' => $transaction->type->value,
                    'source_type' => $transaction->source_type->value,
                    'amount_minor' => $transaction->amount_minor,
                    'occurred_at' => $transaction->occurred_at->toIso8601String(),
                    'reference' => $transaction->reference,
                    'notes' => $transaction->notes,
                ])->all(),
            ],
        ];

        File::put(
            $workingPath.DIRECTORY_SEPARATOR.'manifest.json',
            json_encode($manifest, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR),
        );

        $zip = new ZipArchive;
        $zip->open($zipPath, ZipArchive::CREATE | ZipArchive::OVERWRITE);
        $zip->addFile($workingPath.DIRECTORY_SEPARATOR.'manifest.json', 'manifest.json');

        foreach ($patient->sessions as $session) {
            foreach ($session->attachments as $attachment) {
                $attachmentPath = Storage::disk($attachment->disk)->path($attachment->path);

                if (! File::exists($attachmentPath)) {
                    continue;
                }

                $zip->addFile(
                    $attachmentPath,
                    sprintf('attachments/session-%s/%s', $session->id, basename($attachment->path)),
                );
            }
        }

        $zip->close();
        File::deleteDirectory($workingPath);

        return $zipPath;
    }
}