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
        Schema::create('lgu_submissions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('lgu_id')->constrained()->onDelete('cascade');
            $table->foreignId('submission_program_id')->constrained()->onDelete('cascade');
            $table->enum('status', [
                'Not Yet Submitted',
                'Submitted',
                'For Revision',
                'Accepted',
                'Overdue'
            ])->default('Not Yet Submitted');
            $table->date('submitted_date')->nullable();
            $table->text('remarks')->nullable();
            $table->json('submitted_documents')->nullable(); // Array of submitted document info
            $table->foreignId('reviewed_by')->nullable()->constrained('users')->onDelete('set null');
            $table->timestamp('reviewed_at')->nullable();
            $table->timestamps();

            // Prevent duplicate submissions for same LGU and program
            $table->unique(['lgu_id', 'submission_program_id']);

            $table->index(['status']);
            $table->index(['submitted_date']);
            $table->index(['lgu_id', 'status']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('lgu_submissions');
    }
};