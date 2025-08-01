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
        Schema::create('review_schedules', function (Blueprint $table) {
            $table->id();
            $table->uuid()->unique();
            $table->uuid('employee_id')->comment('Foreign Key (references employees).');
            $table->foreign('employee_id')->references('id')->on('employees')->cascadeOnDelete();
            $table->enum('review_type', ['probation_3_month', 'probation_6_month', 'mid_year', 'annual', 'urgent'])->comment('Type of review');
            $table->date('employee_start_date')->comment('Employee start date for calculation');
            $table->date('due_date')->comment('Review due date');
            $table->date('process_start_date')->comment('8-week process start date (8 weeks before due)');
            $table->date('preparation_due')->comment('Week 1-2: Preparation phase deadline');
            $table->date('self_assessment_due')->comment('Week 3: Self-assessment deadline');
            $table->date('manager_assessment_due')->comment('Week 4: Manager assessment deadline');
            $table->date('multi_source_due')->comment('Week 5: Multi-source feedback deadline');
            $table->date('review_discussion_due')->comment('Week 6-7: Review discussion deadline');
            $table->date('documentation_due')->comment('Week 8: Final documentation deadline');
            $table->enum('status', ['scheduled', 'in_progress', 'completed', 'overdue', 'cancelled'])->default('scheduled');
            $table->foreignId('performance_review_id')->nullable()->constrained('performance_reviews')->onDelete('cascade');
            $table->uuid('manager_id')->nullable()->comment('Assigned manager for review');
            $table->foreign('manager_id')->references('id')->on('employees')->nullOnDelete();
            $table->json('holiday_adjustments')->nullable()->comment('Holiday adjustments made to dates');
            $table->text('notes')->nullable()->comment('Scheduling notes or exceptions');
            $table->boolean('is_rescheduled')->default(false)->comment('Has been rescheduled');
            $table->uuid('rescheduled_by')->nullable()->comment('User who rescheduled');
            $table->foreign('rescheduled_by')->references('uuid')->on('users')->nullOnDelete();
            $table->timestamp('rescheduled_at')->nullable();
            $table->timestamps();

            // Indexes for performance
            $table->index(['employee_id', 'review_type']);
            $table->index(['due_date', 'status']);
            $table->index(['process_start_date']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('review_schedules');
    }
};