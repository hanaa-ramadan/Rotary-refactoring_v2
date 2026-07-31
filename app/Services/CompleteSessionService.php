<?php

declare(strict_types=1);

namespace App\Services;

use App\Enums\SessionStatus;
use App\Models\PatientSession;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class CompleteSessionService
{
    public function __construct(
        private readonly PostLedgerEntriesService $postLedgerEntriesService,
        private readonly ConsumeInventoryService $consumeInventoryService,
    ) {}

    public function complete(PatientSession $session): PatientSession
    {
        return DB::transaction(function () use ($session): PatientSession {
            $session->refresh()->loadMissing('procedures');

            if ($session->status === SessionStatus::Completed) {
                return $session;
            }

            if ($session->status === SessionStatus::Cancelled) {
                throw ValidationException::withMessages([
                    'status' => 'Cancelled sessions cannot be completed.',
                ]);
            }

            if ($session->procedures->isEmpty()) {
                throw ValidationException::withMessages([
                    'procedures' => 'A session must contain at least one procedure before completion.',
                ]);
            }

            $session->update([
                'status' => SessionStatus::Completed,
                'completed_at' => now(),
            ]);

            $totalMinor = (int) $session->procedures
                ->where('charged_amount_minor', '>', 0)
                ->sum('charged_amount_minor');

            $this->postLedgerEntriesService->postForSession($session, $totalMinor);
        $this->consumeInventoryService->consumeForSession($session);

            return $session->refresh();
        });
    }
}
