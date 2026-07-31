<?php

declare(strict_types=1);

namespace App\Support;

final class Money
{
    public static function format(float|int|string|null $amount, string $currency = 'USD'): string
    {
        return sprintf('%s %s', $currency, number_format((float) ($amount ?? 0), 2, '.', ''));
    }
}