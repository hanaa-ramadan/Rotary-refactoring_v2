<?php

declare(strict_types=1);

namespace App\Enums;

use Filament\Support\Contracts\HasLabel;

enum TransactionSource: string implements HasLabel
{
    case Procedure = 'procedure';
    case Payment = 'payment';
    case Adjustment = 'adjustment';
    case Reversal = 'reversal';

    public function getLabel(): ?string
    {
        return $this->label();
    }

    public function label(): string
    {
        return match ($this) {
            self::Procedure => 'Procedure',
            self::Payment => 'Payment',
            self::Adjustment => 'Adjustment',
            self::Reversal => 'Reversal',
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

    /**
     * @return array<string, string>
     */
    public static function manualOptions(): array
    {
        return collect([self::Payment, self::Adjustment])
            ->mapWithKeys(fn (self $case): array => [$case->value => $case->label()])
            ->all();
    }
}
