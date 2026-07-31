<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProcTypeMaterialDefault extends Model
{
    use HasUuids;

    protected $keyType = 'string';
    public $incrementing = false;

    protected $fillable = [
        'id',
        'proc_type_id',
        'material_id',
        'quantity',
        'notes',
    ];

    public function material(): BelongsTo
    {
        return $this->belongsTo(Material::class);
    }

    public function procType(): BelongsTo
    {
        return $this->belongsTo(ProcType::class);
    }

    protected function casts(): array
    {
        return [
            'id' => 'string',
            'quantity' => 'integer',
        ];
    }
}