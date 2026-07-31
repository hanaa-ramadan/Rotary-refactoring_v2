<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('material_usages', function (Blueprint $table): void {
            $table->uuid('id')->primary();
            $table->foreignUuid('procedure_id')->constrained()->cascadeOnDelete();
            $table->foreignUuid('material_id')->constrained()->restrictOnDelete();
            $table->unsignedBigInteger('quantity');
            $table->text('notes')->nullable();
            $table->timestamp('consumed_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('material_usages');
    }
};
