<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('appointments', function (Blueprint $table): void {
            $table->uuid('id')->primary();
            $table->foreignUuid('patient_id')->constrained()->cascadeOnDelete();
            $table->foreignUuid('doctor_id')->constrained()->cascadeOnDelete();
            $table->string('title');
            $table->timestamp('starts_at');
            $table->timestamp('ends_at');
            $table->string('status', 32)->default('scheduled');
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->index(['doctor_id', 'starts_at', 'ends_at']);
            $table->index(['patient_id', 'starts_at']);
        });

        \DB::statement('CREATE TRIGGER IF NOT EXISTS prevent_appointment_overlap_insert BEFORE INSERT ON appointments BEGIN SELECT RAISE(ABORT, \'Appointment overlap detected\') WHERE EXISTS (SELECT 1 FROM appointments WHERE doctor_id = NEW.doctor_id AND status != \'cancelled\' AND starts_at < NEW.ends_at AND ends_at > NEW.starts_at); END;');
        \DB::statement('CREATE TRIGGER IF NOT EXISTS prevent_appointment_overlap_update BEFORE UPDATE ON appointments BEGIN SELECT RAISE(ABORT, \'Appointment overlap detected\') WHERE EXISTS (SELECT 1 FROM appointments WHERE doctor_id = NEW.doctor_id AND status != \'cancelled\' AND id != NEW.id AND starts_at < NEW.ends_at AND ends_at > NEW.starts_at); END;');
    }

    public function down(): void
    {
        \DB::statement('DROP TRIGGER IF EXISTS prevent_appointment_overlap_insert');
        \DB::statement('DROP TRIGGER IF EXISTS prevent_appointment_overlap_update');
        Schema::dropIfExists('appointments');
    }
};
