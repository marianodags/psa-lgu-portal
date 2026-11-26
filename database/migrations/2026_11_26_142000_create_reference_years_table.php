<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('reference_years', function (Blueprint $table) {
            $table->id();
            $table->foreignId('project_requirement_id')->constrained()->onDelete('cascade');
            $table->string('year'); // e.g., '2024', '2025', '2026', '2027 (Partial)'
            $table->string('label')->nullable(); // e.g., '2027 (Partial)'
            $table->date('opening_date')->nullable();
            $table->date('deadline')->nullable();
            $table->boolean('is_active')->default(true);
            $table->integer('sort_order')->default(0);
            $table->timestamps();

            $table->unique(['project_requirement_id', 'year']);
            $table->index(['project_requirement_id', 'is_active', 'sort_order']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('reference_years');
    }
};