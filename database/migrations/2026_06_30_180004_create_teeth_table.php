<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('teeth', function (Blueprint $table): void {
            $table->uuid('id')->primary();
            $table->string('dentition_type', 32);
            $table->unsignedTinyInteger('internal_code');
            $table->string('arch', 16);
            $table->unsignedTinyInteger('quadrant');
            $table->unsignedTinyInteger('sort_order');
            $table->timestamps();

            $table->unique('internal_code');
            $table->index(['dentition_type', 'sort_order']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('teeth');
    }
};
