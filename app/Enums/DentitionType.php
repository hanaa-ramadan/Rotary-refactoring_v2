<?php

declare(strict_types=1);

namespace App\Enums;

enum DentitionType: string
{
    case Permanent = 'permanent';
    case Primary = 'primary';

    public function label(): string
    {
        return match ($this) {
            self::Permanent => 'Permanent',
            self::Primary => 'Primary',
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
