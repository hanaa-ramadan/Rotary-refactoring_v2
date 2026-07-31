<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\PatientSession;
use App\Support\FeatureFlags;

class ConsumeInventoryService
{
    public function __construct(
        private readonly FeatureFlags $featureFlags,
    ) {}

    public function consumeForSession(PatientSession $session): void
    {
        if (! $this->featureFlags->inventoryEnabled()) {
            return;
        }

        $session->loadMissing('procedures.materialUsages.material');

        foreach ($session->procedures as $procedure) {
            foreach ($procedure->materialUsages as $usage) {
                if ($usage->consumed_at !== null || $usage->material === null) {
                    continue;
                }

                $material = $usage->material;
                $material->current_quantity = round(((float) $material->current_quantity) - ((float) $usage->quantity), 3);
                $material->save();

                $usage->update([
                    'consumed_at' => now(),
                ]);
            }
        }
    }
}
