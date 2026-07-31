<?php

declare(strict_types=1);

namespace App\Services;

use App\Enums\AppointmentStatus;
use App\Models\Appointment;
use Carbon\CarbonInterface;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class AppointmentBookingService
{
    /**
     * @param  array<string, mixed>  $attributes
     */
    public function book(array $attributes): Appointment
    {
        return DB::transaction(function () use ($attributes): Appointment {
            $appointment = $attributes['appointment'] ?? null;
            $ignoreAppointmentId = $appointment?->getKey();

            $startsAt = $this->normalizeDateTime($attributes['starts_at']);
            $endsAt = $this->normalizeDateTime($attributes['ends_at']);

            if ($startsAt->greaterThanOrEqualTo($endsAt)) {
                throw ValidationException::withMessages([
                    'ends_at' => 'The appointment end time must be after the start time.',
                ]);
            }

            $query = Appointment::query()
                ->where('doctor_id', $attributes['doctor_id'])
                ->where('starts_at', '<', $endsAt)
                ->where('ends_at', '>', $startsAt)
                ->whereNotIn('status', [
                    AppointmentStatus::Cancelled->value,
                    AppointmentStatus::NoShow->value,
                ]);

            if ($ignoreAppointmentId !== null) {
                $query->whereKeyNot($ignoreAppointmentId);
            }

            if (DB::getDriverName() !== 'sqlite') {
                $query->lockForUpdate();
            }

            if ($query->exists()) {
                throw ValidationException::withMessages([
                    'starts_at' => 'This doctor already has an overlapping appointment.',
                ]);
            }

            $payload = Arr::except($attributes, ['appointment']);
            $payload['starts_at'] = $startsAt;
            $payload['ends_at'] = $endsAt;
            $payload['status'] ??= AppointmentStatus::Scheduled->value;

            if ($appointment instanceof Appointment) {
                $appointment->fill($payload);
                $appointment->save();

                return $appointment->refresh();
            }

            return Appointment::create($payload);
        });
    }

    /**
     * @param  array<string, mixed>  $attributes
     */
    public function reschedule(Appointment $appointment, array $attributes): Appointment
    {
        $attributes['appointment'] = $appointment;

        return $this->book($attributes);
    }

    private function normalizeDateTime(mixed $value): CarbonInterface
    {
        if ($value instanceof CarbonInterface) {
            return $value;
        }

        return now()->parse((string) $value);
    }
}
