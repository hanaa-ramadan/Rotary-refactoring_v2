<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class Material extends Model
{
    protected $keyType = 'string';
    public $incrementing = false;

    protected $fillable = [
        'id',
        'sku',
        'name',
        'unit',
        'current_quantity',
        'reorder_threshold',
        'is_active',
        'notes',
    ];

    protected static function boot(): void
    {
        parent::boot();

        static::creating(function (self $model): void {
            if (empty($model->id)) {
                $model->id = (string) Str::uuid();
            }
        });
    }

    public function isLowStock(): bool
    {
        return (float) $this->current_quantity <= (float) $this->reorder_threshold;
    }

    public function procedureDefaults(): HasMany
    {
        return $this->hasMany(ProcTypeMaterialDefault::class);
    }

    public function usages(): HasMany
    {
        return $this->hasMany(MaterialUsage::class);
    }

    protected function stockStatus(): Attribute
    {
        return Attribute::make(
            get: fn (): string => $this->isLowStock() ? 'Low stock' : 'Healthy',
        );
    }

    protected function casts(): array
    {
        return [
            'id' => 'string',
            'current_quantity' => 'float',
            'reorder_threshold' => 'integer',
            'is_active' => 'boolean',
        ];
    }
}