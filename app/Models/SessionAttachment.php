<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SessionAttachment extends Model
{
    use HasUuids;

    protected $keyType = 'string';
    public $incrementing = false;

    protected $fillable = [
        'id',
        'patient_session_id',
        'disk',
        'path',
        'original_name',
        'mime_type',
        'size_bytes',
        'sha256',
        'metadata',
        'sort_order',
    ];

    public function session(): BelongsTo
    {
        return $this->belongsTo(PatientSession::class, 'patient_session_id');
    }

    protected function casts(): array
    {
        return [
            'id' => 'string',
            'size_bytes' => 'integer',
        ];
    }
}