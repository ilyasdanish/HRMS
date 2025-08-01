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
        Schema::create('performance_goals', function (Blueprint $table) {
            $table->id();
            $table->uuid()->unique();
            $table->uuid('employee_id')->comment('Foreign Key (references employees).');
            $table->foreign('employee_id')->references('id')->on('employees')->cascadeOnDelete();
            $table->foreignId('performance_review_id')->nullable()->constrained('performance_reviews')->onDelete('cascade');
            $table->string('title', 500)->comment('Goal title/description');
            $table->text('description')->nullable()->comment('Detailed goal description');
            $table->text('target_criteria')->nullable()->comment('Success criteria/targets');
            $table->date('start_date')->nullable()->comment('Goal start date');
            $table->date('target_date')->nullable()->comment('Goal target completion date');
            $table->enum('status', ['draft', 'active', 'completed', 'cancelled', 'carried_over'])->default('active');
            $table->enum('priority', ['low', 'medium', 'high', 'critical'])->default('medium');
            $table->decimal('progress_percentage', 5, 2)->default(0.00)->comment('Progress percentage 0-100');
            $table->text('progress_notes')->nullable()->comment('Progress update notes');
            $table->enum('achievement_level', ['not_achieved', 'partially_achieved', 'fully_achieved', 'exceeded'])->nullable();
            $table->text('final_comments')->nullable()->comment('Final assessment comments');
            $table->uuid('created_by')->nullable()->comment('User who created the goal');
            $table->foreign('created_by')->references('uuid')->on('users')->nullOnDelete();
            $table->boolean('is_carried_over')->default(false)->comment('Goal carried over from previous review');
            $table->uuid('previous_goal_id')->nullable()->comment('Reference to previous goal if carried over');
            $table->softDeletes();
            $table->timestamps();
        });

        // Add foreign key to previous_goal_id after the table is created
        Schema::table('performance_goals', function (Blueprint $table) {
            $table->foreign('previous_goal_id')
                ->references('uuid')
                ->on('performance_goals')
                ->nullOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('performance_goals');
    }
};
