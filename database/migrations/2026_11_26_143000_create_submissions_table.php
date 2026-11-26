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
        Schema::create('submissions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('lgu_id')->constrained()->onDelete('cascade');
            $table->foreignId('project_id')->constrained()->onDelete('cascade');
            $table->foreignId('project_requirement_id')->constrained()->onDelete('cascade');
            $table->foreignId('reference_year_id')->constrained()->onDelete('cascade');
            $table->enum('status', [
                'Not Submitted',
                'Draft',
                'Submitted',
                'Under Review',
                'Returned for Revision',
                'Approved',
            ])->default('Not Submitted');
            $table->date('submitted_date')->nullable();
            $table->text('remarks')->nullable();
            $table->text('revision_notes')->nullable();
            $table->foreignId('reviewed_by')->nullable()->constrained('users')->onDelete('set null');
            $table->timestamp('reviewed_at')->nullable();
            $table->timestamps();

            // Ensure unique submission per LGU, project, requirement, and reference year
            $table->unique([
                'lgu_id',
                'project_id',
                'project_requirement_id',
                'reference_year_id'
            ], 'unique_submission');

            $table->index(['lgu_id', 'status']);
            $table->index(['project_id', 'status']);
            $table->index(['project_requirement_id', 'status']);
            $table->index(['reference_year_id', 'status']);
            $table->index(['status']);
            $table->index(['submitted_date']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('submissions');
    }
};