<?php

declare(strict_types=1);

namespace App\Models;

use App\Enums\DentitionType;
use App\Services\ToothNamingService;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Tooth extends Model
{
    use HasUuids;

    protected $keyType = 'string';
    public $incrementing = false;

    protected $fillable = [
        'dentition_type',
        'internal_code',
        'arch',
        'quadrant',
        'sort_order',
    ];

    public function patientStates(): HasMany
    {
        return $this->hasMany(PatientTooth::class);
    }

    public function procedures(): HasMany
    {
        return $this->hasMany(Procedure::class);
    }

    public function scopeOrdered(Builder $query): Builder
    {
        return $query->orderBy('dentition_type')->orderBy('sort_order');
    }

    public function displayLabel(): string
    {
        return app(ToothNamingService::class)->label($this);
    }

    public function secondaryDisplayLabel(): ?string
    {
        return app(ToothNamingService::class)->secondaryLabel($this);
    }

    protected function casts(): array
    {
        return [
            'id' => 'string',
            'dentition_type' => DentitionType::class,
            'internal_code' => 'integer',
        ];
    }
}
