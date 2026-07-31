<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Enums\TransactionSource;
use App\Enums\TransactionType;
use App\Models\Patient;
use App\Models\Transaction;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class FinancialLedgerTest extends TestCase
{
    use RefreshDatabase;

    public function test_transaction_update_throws_immutability_exception(): void
    {
        $patient = Patient::create([
            'id' => (string) \Str::uuid(),
            'full_name' => 'Test Patient',
        ]);

        $transaction = Transaction::create([
            'id' => (string) \Str::uuid(),
            'patient_id' => $patient->id,
            'type' => TransactionType::Debit,
            'source_type' => TransactionSource::Payment->value,
            'amount_minor' => 100,
            'occurred_at' => now(),
        ]);

        $this->expectException(\RuntimeException::class);
        $this->expectExceptionMessage('Transaction immutability violation');

        $transaction->update(['amount_minor' => 200]);
    }

    public function test_transaction_delete_throws_immutability_exception(): void
    {
        $patient = Patient::create([
            'id' => (string) \Str::uuid(),
            'full_name' => 'Test Patient',
        ]);

        $transaction = Transaction::create([
            'id' => (string) \Str::uuid(),
            'patient_id' => $patient->id,
            'type' => TransactionType::Debit,
            'source_type' => TransactionSource::Payment->value,
            'amount_minor' => 100,
            'occurred_at' => now(),
        ]);

        $this->expectException(\RuntimeException::class);
        $this->expectExceptionMessage('Transaction immutability violation');

        $transaction->delete();
    }

    public function test_transaction_accepts_only_minor_unit_integers(): void
    {
        $patient = Patient::create([
            'id' => (string) \Str::uuid(),
            'full_name' => 'Test Patient',
        ]);

        $transaction = Transaction::create([
            'id' => (string) \Str::uuid(),
            'patient_id' => $patient->id,
            'type' => TransactionType::Debit,
            'source_type' => TransactionSource::Payment->value,
            'amount_minor' => 100,
            'occurred_at' => now(),
        ]);

        $this->assertDatabaseHas('transactions', [
            'id' => $transaction->id,
            'amount_minor' => 100,
        ]);
    }
}