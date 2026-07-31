<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ProcType extends Model
{
    use HasUuids;

    protected $keyType = 'string';
    public $incrementing = false;

    protected $fillable = [
        'id',
        'code',
        'name',
        'description',
        'default_fee_minor',
        'is_active',
    ];

    public function materialDefaults(): HasMany
    {
        return $this->hasMany(ProcTypeMaterialDefault::class);
    }

    public function procedures(): HasMany
    {
        return $this->hasMany(Procedure::class);
    }

    protected function casts(): array
    {
        return [
            'id' => 'string',
            'default_fee_minor' => 'integer',
            'is_active' => 'boolean',
        ];
    }
}