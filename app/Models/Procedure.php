<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Procedure extends Model
{
    use HasUuids;

    protected $keyType = 'string';
    public $incrementing = false;

    protected $fillable = [
        'id',
        'patient_session_id',
        'proc_type_id',
        'tooth_id',
        'doctor_id',
        'notes',
        'default_fee_minor',
        'charged_amount_minor',
        'price_override_reason',
        'performed_at',
    ];

    public function doctor(): BelongsTo
    {
        return $this->belongsTo(Doctor::class);
    }

    public function materialUsages(): HasMany
    {
        return $this->hasMany(MaterialUsage::class);
    }

    public function procType(): BelongsTo
    {
        return $this->belongsTo(ProcType::class);
    }

    public function session(): BelongsTo
    {
        return $this->belongsTo(PatientSession::class, 'patient_session_id');
    }

    public function tooth(): BelongsTo
    {
        return $this->belongsTo(Tooth::class);
    }

    protected function isPriceOverridden(): Attribute
    {
        return Attribute::make(
            get: fn(): bool => $this->charged_amount_minor !== $this->default_fee_minor,
        );
    }

    protected function casts(): array
    {
        return [
            'id' => 'string',
            'default_fee_minor' => 'integer',
            'charged_amount_minor' => 'integer',
            'performed_at' => 'datetime',
        ];
    }
}