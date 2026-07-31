<?php

declare(strict_types=1);

namespace App\Enums;

enum ToothDisplaySystem: string
{
    case Fdi = 'fdi';
    case Universal = 'universal';

    /**
     * @return array<string, string>
     */
    public static function options(): array
    {
        return [
            self::Fdi->value => 'FDI',
            self::Universal->value => 'Universal',
        ];
    }

    public function label(): string
    {
        return match ($this) {
            self::Fdi => 'FDI',
            self::Universal => 'Universal',
        };
    }
}
