<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Enums\DentitionType;
use App\Models\Tooth;
use Illuminate\Database\Seeder;

class TeethSeeder extends Seeder
{
    public function run(): void
    {
        foreach ($this->permanentTeeth() as $tooth) {
            $tooth['id'] = (string) \Str::uuid();
            Tooth::query()->updateOrCreate(
                [
                    'internal_code' => $tooth['internal_code'],
                ],
                $tooth,
            );
        }

        foreach ($this->primaryTeeth() as $tooth) {
            $tooth['id'] = (string) \Str::uuid();
            Tooth::query()->updateOrCreate(
                [
                    'internal_code' => $tooth['internal_code'],
                ],
                $tooth,
            );
        }
    }

    /**
     * @return array<int, array<string, int|string>>
     */
    private function permanentTeeth(): array
    {
        return array_map(
            fn (int $internalCode): array => [
                'dentition_type' => DentitionType::Permanent,
                'internal_code' => $internalCode,
                'arch' => $internalCode <= 16 ? 'upper' : 'lower',
                'quadrant' => match (true) {
                    $internalCode <= 8 => 1,
                    $internalCode <= 16 => 2,
                    $internalCode <= 24 => 3,
                    default => 4,
                },
                'sort_order' => $internalCode,
            ],
            range(1, 32),
        );
    }

    /**
     * @return array<int, array<string, int|string>>
     */
    private function primaryTeeth(): array
    {
        return array_map(
            fn (int $internalCode): array => [
                'dentition_type' => DentitionType::Primary,
                'internal_code' => $internalCode,
                'arch' => $internalCode <= 42 ? 'upper' : 'lower',
                'quadrant' => match (true) {
                    $internalCode <= 37 => 1,
                    $internalCode <= 42 => 2,
                    $internalCode <= 47 => 3,
                    default => 4,
                },
                'sort_order' => $internalCode - 32,
            ],
            range(33, 52),
        );
    }
}
