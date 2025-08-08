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
        Schema::create('performance_reviews', function (Blueprint $table) {
            $table->id();
            $table->uuid()->unique(); // Unique identifier
            $table->uuid('employee_id')->comment('Foreign Key (references employees).');
            $table->foreign('employee_id')->references('id')->on('employees')->cascadeOnDelete();
            $table->enum('type', ['probation', 'mid-year', 'annual', 'urgent']);
            $table->date('start_date')->nullable();
            $table->date('end_date')->nullable();
            $table->enum('phase', ['preparation', 'self', 'manager', 'multi-source', 'review', 'sign-offs', 'finished'])->default('preparation');
            $table->date('phase_due_date')->nullable();
            $table->date('completion_date')->nullable();
            $table->boolean('is_archived')->default(false);
            $table->timestamps();
        });

        Schema::create('review_feedbacks', function (Blueprint $table) {
            $table->id();
            $table->uuid()->unique();
            $table->foreignId('review_id')->constrained('performance_reviews')->cascadeOnDelete();
            $table->uuid('reviewer_id')->comment('Foreign Key (references employees).');
            $table->foreign('reviewer_id')->references('id')->on('employees')->cascadeOnDelete();
            $table->enum('source', ['self', 'manager', 'peer', 'direct-report', 'internal-customer']);
            $table->tinyInteger('status')->default(0)->comment('In Draft or Submitted');
            $table->timestamps();
        });

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('review_feedbacks');
        Schema::dropIfExists('performance_reviews');
    }
};
