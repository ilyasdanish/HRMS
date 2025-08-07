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
        Schema::create('performance_metas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('performance_review_id')->constrained('performance_reviews')->onDelete('cascade');
            $table->foreignId('review_feedback_id')->constrained('review_feedbacks')->onDelete('cascade');
            $table->string('meta_key', '500')->comment('Meta key.');
            $table->text('meta_value')->nullable()->comment('Meta value');
            $table->string('meta_description')->nullable()->comment('Extra description');
            $table->enum('reviewer_type', ['self', 'manager', 'peer', 'direct-report', 'internal-customer'])->comment('Type of source');
            $table->softDeletes();
            $table->timestamps();

            // Indexes for performance
            $table->index(['performance_review_id', 'review_feedback_id']);
            $table->index(['performance_review_id', 'meta_key']);
            $table->index(['review_feedback_id', 'meta_key']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('performance_metas');
    }
};
