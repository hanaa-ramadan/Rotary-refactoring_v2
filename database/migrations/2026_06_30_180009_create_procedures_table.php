<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('procedures', function (Blueprint $table): void {
            $table->uuid('id')->primary();
            $table->foreignUuid('patient_session_id')->constrained()->cascadeOnDelete();
            $table->foreignUuid('proc_type_id')->constrained()->restrictOnDelete();
            $table->foreignUuid('tooth_id')->constrained()->restrictOnDelete();
            $table->foreignUuid('doctor_id')->nullable()->constrained()->nullOnDelete();
            $table->text('notes')->nullable();
            $table->unsignedBigInteger('default_fee_minor')->default(0);
            $table->unsignedBigInteger('charged_amount_minor')->default(0);
            $table->text('price_override_reason')->nullable();
            $table->timestamp('performed_at')->nullable();
            $table->timestamps();

            $table->index(['patient_session_id', 'tooth_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('procedures');
    }
};
