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
        Schema::create('performance_questions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('review_feedback_id')->constrained('review_feedbacks')->onDelete('cascade');
            $table->string('question', '400')->nullable()->comment('Asked questions');
            $table->json('comments')->nullable()->comment('Comments for the question' );
            $table->enum('reviewer_type', ['self', 'manager', 'peer', 'direct-report', 'internal-customer'])->comment('Type of source');
            $table->timestamps();

            // Indexes for performance
            $table->index(['review_feedback_id', 'question']);
            $table->index(['question', 'reviewer_type']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('performance_questions');
    }
};
