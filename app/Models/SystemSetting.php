<?php

declare(strict_types=1);

namespace App\Models;

use App\Enums\ToothDisplaySystem;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

class SystemSetting extends Model
{
    use HasUuids;

    protected $keyType = 'string';
    public $incrementing = false;

    protected $fillable = [
        'id',
        'tooth_display_system',
        'license_token',
    ];

    public static function current(): self
    {
        /** @var self */
        return static::query()->firstOrNew([], [
            'tooth_display_system' => ToothDisplaySystem::Fdi,
        ]);
    }

    protected function casts(): array
    {
        return [
            'id' => 'string',
            'tooth_display_system' => ToothDisplaySystem::class,
        ];
    }
}
