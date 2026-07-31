<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('transactions', function (Blueprint $table): void {
            $table->uuid('id')->primary();
            $table->foreignUuid('patient_id')->constrained()->cascadeOnDelete();
            $table->foreignUuid('patient_session_id')->nullable()->constrained()->nullOnDelete();
            $table->string('type', 16);
            $table->string('source_type', 32);
            $table->unsignedBigInteger('source_id')->nullable();
            $table->unsignedBigInteger('amount_minor');
            $table->timestamp('occurred_at');
            $table->string('reference')->nullable();
            $table->text('notes')->nullable();
            $table->foreignUuid('reversal_of_id')->nullable()->constrained('transactions')->nullOnDelete();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();

            $table->index(['patient_id', 'occurred_at']);
            $table->index(['source_type', 'source_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('transactions');
    }
};
