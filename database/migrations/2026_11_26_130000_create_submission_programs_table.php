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
        Schema::create('submission_programs', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->text('description')->nullable();
            $table->text('submission_instructions')->nullable();
            $table->date('opening_date');
            $table->date('deadline');
            $table->json('required_documents')->nullable(); // Array of required document names
            $table->enum('status', ['Draft', 'Active', 'Closed'])->default('Draft');
            $table->string('year')->nullable(); // e.g., '2024', '2025', 'FY2024'
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->index(['status', 'is_active']);
            $table->index(['opening_date', 'deadline']);
            $table->index(['year', 'is_active']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('submission_programs');
    }
};