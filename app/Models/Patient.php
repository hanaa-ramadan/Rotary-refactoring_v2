<?php

declare(strict_types=1);

namespace App\Models;

use App\Enums\DentitionType;
use App\Enums\ToothStatus;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;

class Patient extends Model
{
    use HasUuids;

    protected $keyType = 'string';
    public $incrementing = false;

    protected $fillable = [
        'id',
        'record_number',
        'full_name',
        'gender',
        'blood_type',
        'insurance',
        'birth_date',
        'phone',
        'secondary_phone',
        'email',
        'address',
        'notes',
        'chart_preference',
    ];

    public function appointments(): HasMany
    {
        return $this->hasMany(Appointment::class);
    }

    public function prescriptions(): HasMany
    {
        return $this->hasMany(Prescription::class)->latest();
    }

    public function procedures(): HasManyThrough
    {
        return $this->hasManyThrough(Procedure::class, PatientSession::class);
    }

    public function sessions(): HasMany
    {
        return $this->hasMany(PatientSession::class);
    }

    public function teeth(): HasMany
    {
        return $this->hasMany(PatientTooth::class);
    }

    public function transactions(): HasMany
    {
        return $this->hasMany(Transaction::class);
    }

    protected function activeTeethCount(): Attribute
    {
        return Attribute::make(
            get: function (): int {
                $hiddenToothIds = $this->teeth()
                    ->whereIn('status', [ToothStatus::Missing, ToothStatus::Extracted])
                    ->pluck('tooth_id');

                $baseCount = $this->chart_preference === DentitionType::Primary ? 20 : 32;

                return max($baseCount - $hiddenToothIds->count(), 0);
            },
        );
    }

    protected function ledgerBalanceMinor(): Attribute
    {
        return Attribute::make(
            get: fn (): int => (int) $this->transactions()
                ->selectRaw("
                    COALESCE(SUM(CASE WHEN type = 'debit' THEN amount_minor ELSE 0 END), 0) -
                    COALESCE(SUM(CASE WHEN type = 'credit' THEN amount_minor ELSE 0 END), 0) as balance
                ")
                ->value('balance'),
        );
    }

    protected function casts(): array
    {
        return [
            'id' => 'string',
            'birth_date' => 'date',
            'chart_preference' => DentitionType::class,
        ];
    }
}