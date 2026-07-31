<?php

declare(strict_types=1);

namespace App\Enums;

enum ToothStatus: string
{
    case Present = 'present';
    case Missing = 'missing';
    case Extracted = 'extracted';
    case Restored = 'restored';
    case Carious = 'carious';

    public function label(): string
    {
        return match ($this) {
            self::Present => 'Present',
            self::Missing => 'Missing',
            self::Extracted => 'Extracted',
            self::Restored => 'Restored',
            self::Carious => 'Carious',
        };
    }

    /**
     * @return array<string, string>
     */
    public static function options(): array
    {
        return collect(self::cases())
            ->mapWithKeys(fn (self $case): array => [$case->value => $case->label()])
            ->all();
    }
}
