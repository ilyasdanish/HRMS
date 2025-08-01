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
        Schema::create('performance_comments', function (Blueprint $table) {
            $table->id();
            $table->uuid()->unique();
            $table->foreignId('performance_review_id')->constrained('performance_reviews')->onDelete('cascade');
            $table->uuid('commenter_id')->comment('User who made the comment');
            $table->foreign('commenter_id')->references('uuid')->on('users')->cascadeOnDelete();
            $table->enum('comment_type', ['self_assessment', 'manager_feedback', 'peer_feedback', 'development_note', 'meeting_note', 'goal_progress', 'general'])->comment('Type of comment');
            $table->string('section')->nullable()->comment('Which section/category this comment relates to');
            $table->text('comment')->comment('The actual comment text');
            $table->json('attachments')->nullable()->comment('File attachments related to comment');
            $table->boolean('is_confidential')->default(false)->comment('Comment visible only to HR and manager');
            $table->boolean('is_development_focused')->default(false)->comment('Comment is development/improvement focused');
            $table->enum('visibility', ['employee_manager_hr', 'manager_hr_only', 'hr_only', 'public'])->default('employee_manager_hr')->comment('Who can see this comment');
            $table->timestamp('commented_at')->useCurrent();
            $table->uuid('replied_to')->nullable()->comment('If this is a reply to another comment');

            $table->softDeletes();
            $table->timestamps();

            // Indexes for performance
            $table->index(['performance_review_id', 'comment_type']);
            $table->index(['commenter_id', 'commented_at']);


        });

        // Add the self-referencing FK after table creation
        Schema::table('performance_comments', function (Blueprint $table) {
            $table->foreign('replied_to')
                ->references('uuid')
                ->on('performance_comments')
                ->nullOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('performance_comments');
    }
};
