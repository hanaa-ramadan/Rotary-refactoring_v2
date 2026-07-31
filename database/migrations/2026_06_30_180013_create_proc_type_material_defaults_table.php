<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('proc_type_material_defaults', function (Blueprint $table): void {
            $table->uuid('id')->primary();
            $table->foreignUuid('proc_type_id')->constrained()->cascadeOnDelete();
            $table->foreignUuid('material_id')->constrained()->cascadeOnDelete();
            $table->unsignedBigInteger('quantity')->default(1);
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->unique(['proc_type_id', 'material_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('proc_type_material_defaults');
    }
};
