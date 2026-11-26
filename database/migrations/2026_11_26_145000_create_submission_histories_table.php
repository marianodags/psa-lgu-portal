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
        Schema::create('submission_histories', function (Blueprint $table) {
            $table->id();
            $table->foreignId('submission_id')->constrained()->onDelete('cascade');
            $table->enum('old_status', [
                'Not Submitted',
                'Draft',
                'Submitted',
                'Under Review',
                'Returned for Revision',
                'Approved',
            ]);
            $table->enum('new_status', [
                'Not Submitted',
                'Draft',
                'Submitted',
                'Under Review',
                'Returned for Revision',
                'Approved',
            ]);
            $table->text('remarks')->nullable();
            $table->foreignId('changed_by')->constrained('users')->onDelete('cascade');
            $table->timestamps();

            $table->index(['submission_id', 'created_at']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('submission_histories');
    }
};