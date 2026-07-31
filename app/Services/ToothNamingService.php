<?php

declare(strict_types=1);

namespace App\Services;

use App\Enums\ToothDisplaySystem;
use App\Models\SystemSetting;
use App\Models\Tooth;
use App\Models\User;
use Illuminate\Contracts\Auth\Factory as AuthFactory;

class ToothNamingService
{
    private ?ToothDisplaySystem $resolvedSystem = null;

    public function __construct(
        private readonly AuthFactory $auth,
    ) {}

    public function label(Tooth|int $tooth, ?User $user = null): string
    {
        return $this->labelsFor($tooth, $user)['primary'];
    }

    public function secondaryLabel(Tooth|int $tooth, ?User $user = null): ?string
    {
        return $this->labelsFor($tooth, $user)['secondary'];
    }

    public function system(?User $user = null): ToothDisplaySystem
    {
        $user ??= $this->authenticatedUser();

        if ($user?->canOverrideToothDisplaySystem() && $user->tooth_display_system instanceof ToothDisplaySystem) {
            return $user->tooth_display_system;
        }

        return $this->resolvedSystem ??= SystemSetting::current()->tooth_display_system;
    }

    /**
     * @return array{primary:string,secondary:?string,system:string}
     */
    public function labelsFor(Tooth|int $tooth, ?User $user = null): array
    {
        $tooth = $this->resolveTooth($tooth);
        $system = $this->system($user);

        [$primary, $secondary] = match ($system) {
            ToothDisplaySystem::Fdi => [$this->fdiLabel($tooth), $this->universalLabel($tooth)],
            ToothDisplaySystem::Universal => [$this->universalLabel($tooth), $this->fdiLabel($tooth)],
        };

        return [
            'primary' => $primary,
            'secondary' => $secondary,
            'system' => $system->value,
        ];
    }

    private function authenticatedUser(): ?User
    {
        $user = $this->auth->guard()->user();

        return $user instanceof User ? $user : null;
    }

    private function resolveTooth(Tooth|int $tooth): Tooth
    {
        if ($tooth instanceof Tooth) {
            return $tooth;
        }

        return Tooth::query()->where('internal_code', $tooth)->firstOrFail();
    }

    private function fdiLabel(Tooth $tooth): string
    {
        $internalCode = $tooth->internal_code;

        if ($internalCode <= 32) {
            return match (true) {
                $internalCode <= 8 => (string) ($internalCode + 10),
                $internalCode <= 16 => (string) ($internalCode + 12),
                $internalCode <= 24 => (string) ($internalCode + 14),
                default => (string) ($internalCode + 16),
            };
        }

        return match (true) {
            $internalCode <= 37 => (string) ($internalCode + 18),
            $internalCode <= 42 => (string) ($internalCode + 23),
            $internalCode <= 47 => (string) ($internalCode + 28),
            default => (string) ($internalCode + 33),
        };
    }

    private function universalLabel(Tooth $tooth): string
    {
        $internalCode = $tooth->internal_code;

        if ($internalCode <= 16) {
            return (string) $internalCode;
        }

        if ($internalCode <= 32) {
            return (string) (49 - $internalCode);
        }

        $index = $internalCode <= 42
            ? $internalCode - 33
            : 52 - $internalCode + 10;

        return chr(ord('A') + $index);
    }
}
