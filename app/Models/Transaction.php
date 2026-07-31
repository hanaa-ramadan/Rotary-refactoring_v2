<?php

declare(strict_types=1);

namespace App\Models;

use App\Enums\TransactionSource;
use App\Enums\TransactionType;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class Transaction extends Model
{
    protected $keyType = 'string';
    public $incrementing = false;

    protected $fillable = [
        'id',
        'patient_id',
        'patient_session_id',
        'type',
        'source_type',
        'source_id',
        'amount_minor',
        'occurred_at',
        'reference',
        'notes',
        'reversal_of_id',
        'created_by',
    ];

    protected static function boot(): void
    {
        parent::boot();

        static::creating(function (self $model): void {
            if (empty($model->id)) {
                $model->id = (string) Str::uuid();
            }
        });

        static::updating(function (self $model): void {
            throw new \RuntimeException('Transaction immutability violation: updates are not allowed.');
        });

        static::deleting(function (self $model): void {
            throw new \RuntimeException('Transaction immutability violation: deletions are not allowed.');
        });
    }

    public function createdBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function patient(): BelongsTo
    {
        return $this->belongsTo(Patient::class);
    }

    public function reversalEntries(): HasMany
    {
        return $this->hasMany(self::class, 'reversal_of_id');
    }

    public function reversalOf(): BelongsTo
    {
        return $this->belongsTo(self::class, 'reversal_of_id');
    }

    public function session(): BelongsTo
    {
        return $this->belongsTo(PatientSession::class, 'patient_session_id');
    }

    protected function casts(): array
    {
        return [
            'id' => 'string',
            'type' => TransactionType::class,
            'source_type' => TransactionSource::class,
            'amount_minor' => 'integer',
            'occurred_at' => 'datetime',
        ];
    }
}