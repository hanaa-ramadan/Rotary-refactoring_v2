<?php

declare(strict_types=1);

namespace App\Services;

use App\Enums\TransactionSource;
use App\Enums\TransactionType;
use App\Models\PatientSession;
use App\Models\Transaction;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

class PostLedgerEntriesService
{
    public function postForSession(PatientSession $session, int $totalMinor): void
    {
        $session->loadMissing(['procedures', 'patient']);

        if ($session->transactions()->exists()) {
            throw ValidationException::withMessages([
                'status' => 'Ledger entries have already been posted for this session.',
            ]);
        }

        if ($totalMinor <= 0) {
            return;
        }

        Transaction::create([
            'patient_id' => $session->patient_id,
            'patient_session_id' => $session->id,
            'type' => TransactionType::Debit,
            'source_type' => TransactionSource::Procedure,
            'source_id' => null,
            'amount_minor' => $totalMinor,
            'occurred_at' => $session->completed_at ?? now(),
            'reference' => 'SESSION-'.$session->id,
            'notes' => null,
            'created_by' => Auth::id(),
        ]);
    }
}