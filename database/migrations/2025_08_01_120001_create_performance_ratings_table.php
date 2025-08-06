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
        Schema::create('performance_ratings', function (Blueprint $table) {
            $table->id();
            $table->uuid()->unique();
            $table->foreignId('review_feedback_id')->constrained('review_feedbacks')->onDelete('cascade');
            $table->string('category')->comment('Rating category (technical_skills, quality_of_work, etc.)');
            $table->string('subcategory')->nullable()->comment('Subcategory within main category');
            $table->integer('rating')->comment('Rating value 1-5 scale');
            $table->text('comments')->nullable()->comment('Detailed comments for this rating');
            $table->text('examples')->nullable()->comment('Specific examples supporting the rating');
            $table->text('improvement_suggestions')->nullable()->comment('Suggestions for improvement');
            $table->boolean('requires_development')->default(false)->comment('Flagged for development focus');
            $table->enum('rating_type', ['self', 'manager', 'peer', 'direct-report', 'internal-customer'])->comment('Type of rating source');
            $table->timestamps();

            // Indexes for performance
            $table->index(['review_feedback_id', 'category']);
            $table->index(['rating', 'category']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('performance_ratings');
    }
};
