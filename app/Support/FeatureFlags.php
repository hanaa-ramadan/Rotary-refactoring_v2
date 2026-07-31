<?php

declare(strict_types=1);

namespace App\Support;

final readonly class FeatureFlags
{
    public function __construct(
        private bool $inventoryEnabled,
    ) {}

    public function inventoryEnabled(): bool
    {
        return $this->inventoryEnabled;
    }
}
