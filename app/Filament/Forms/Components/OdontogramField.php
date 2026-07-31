<?php

declare(strict_types=1);

namespace App\Filament\Forms\Components;

use App\Enums\DentitionType;
use App\Enums\ToothStatus;
use App\Models\Patient;
use App\Models\Tooth;
use App\Services\ToothNamingService;
use Closure;
use Filament\Forms\Components\Field;

class OdontogramField extends Field
{
    protected string $view = 'filament.forms.components.odontogram-field';

    protected Patient|int|Closure|null $patient = null;

    public function patient(Patient|int|Closure|null $patient): static
    {
        $this->patient = $patient;

        return $this;
    }

    public function getDefaultDentition(): string
    {
        return $this->getPatientRecord()?->chart_preference?->value ?? DentitionType::Permanent->value;
    }

    /**
     * @return array<string, array<string, array<int, array<string, int|string|bool>>>>
     */
    public function getToothMaps(): array
    {
        $patient = $this->getPatientRecord();
        $naming = app(ToothNamingService::class);
        $system = $naming->system()->value;
        $lockedToothIds = $patient?->teeth()
            ->whereIn('status', [ToothStatus::Missing, ToothStatus::Extracted])
            ->pluck('tooth_id')
            ->all() ?? [];

        $toothStatusMap = $patient?->teeth()
            ->get()
            ->mapWithKeys(fn ($pt): array => [$pt->tooth_id => $pt->status->value])
            ->all() ?? [];

        $teeth = Tooth::query()->ordered()->get()->groupBy(fn (Tooth $tooth): string => $tooth->dentition_type->value);

        return $teeth->map(function ($dentitionTeeth) use ($lockedToothIds, $naming, $system, $toothStatusMap): array {
            $grouped = $dentitionTeeth->groupBy(fn (Tooth $tooth): string => $tooth->arch);

            $mapRows = function ($collection) use ($naming, $system, $lockedToothIds, $toothStatusMap): array {
                return $collection->values()->map(fn (Tooth $tooth): array => [
                    'id' => $tooth->id,
                    'primary' => $naming->label($tooth),
                    'secondary' => $naming->secondaryLabel($tooth),
                    'quadrant_label' => $system === 'fdi' ? substr($naming->label($tooth), 0, 1) : null,
                    'internal_code' => $tooth->internal_code,
                    'disabled' => in_array($tooth->id, $lockedToothIds, true),
                    'status' => $toothStatusMap[$tooth->id] ?? ToothStatus::Present->value,
                ]);
            };

            return [
                'maxilla' => $mapRows($grouped->get('upper', collect())),
                'mandible' => $mapRows($grouped->get('lower', collect())),
            ];
        })->all();
    }

    /**
     * @return array<string, string>
     */
    public function getToothStatusMap(): array
    {
        $patient = $this->getPatientRecord();

        if (! $patient) {
            return [];
        }

        return $patient->teeth()
            ->get()
            ->mapWithKeys(fn ($pt): array => [$pt->tooth_id => $pt->status->value])
            ->all();
    }

    public function getDisplaySystem(): string
    {
        return app(ToothNamingService::class)->system()->label();
    }

    private function getPatientRecord(): ?Patient
    {
        $patient = $this->evaluate($this->patient);

        if ($patient instanceof Patient) {
            return $patient;
        }

        if (is_int($patient)) {
            return Patient::query()->find($patient);
        }

        return null;
    }
}
