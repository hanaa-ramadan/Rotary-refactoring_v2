<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Doctor extends Model
{
    use HasUuids;

    protected $with = ['user'];

    protected $keyType = 'string';
    public $incrementing = false;

    protected $fillable = [
        'id',
        'user_id',
        'full_name',
        'avatar',
        'specialty',
        'license_number',
        'phone',
        'email',
        'notes',
        'is_active',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function appointments(): HasMany
    {
        return $this->hasMany(Appointment::class);
    }

    public function procedures(): HasMany
    {
        return $this->hasMany(Procedure::class);
    }

    public function sessions(): HasMany
    {
        return $this->hasMany(PatientSession::class);
    }

    public function prescriptions(): HasMany
    {
        return $this->hasMany(Prescription::class)->latest();
    }

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }
    
    public function getMonthlyAppointmentsCount()
    {
        return $this->appointments()
            ->selectRaw("count(*) as count, strftime('%Y-%m', starts_at) as month")
            ->groupBy('month')
            ->orderBy('month', 'DESC')
            ->limit(6)
            ->get()
            ->map(fn($item) => ['month' => $item->month, 'count' => $item->count]);
    }
}