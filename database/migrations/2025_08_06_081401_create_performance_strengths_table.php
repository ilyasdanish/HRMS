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
        Schema::create('performance_strengths', function (Blueprint $table) {
            $table->id();
            $table->foreignId('review_feedback_id')->constrained('review_feedbacks')->onDelete('cascade');
            $table->json('question1')->nullable()->comment('Key strengths');
            $table->json('question2')->nullable()->comment('Improvements areas');
            $table->enum('reviewer_type', ['self', 'manager', 'peer', 'direct-report', 'internal-customer'])->comment('Type of source');
            $table->timestamps();

            // Indexes for performance
            $table->index(['review_feedback_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('performance_strengths');
    }
};
