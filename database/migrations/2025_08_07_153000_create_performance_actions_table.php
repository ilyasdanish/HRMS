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
        Schema::create('performance_actions', function (Blueprint $table) {
            $table->id();
            $table->string('title', 500)->comment('Action item');
            $table->uuid()->unique();
            $table->uuid('owner_id')->comment('Foreign Key (references employees).');
            $table->foreign('owner_id')->references('id')->on('employees')->cascadeOnDelete();
            $table->foreignId('performance_review_id')->nullable()->constrained('performance_reviews')->onDelete('cascade');
            $table->date('due_date')->nullable()->comment('Action item due date');
            $table->string('status', 30)->default('ongoing')->comment('Status of the action');
            $table->uuid('created_by')->nullable()->comment('User who created the action item');
            $table->foreign('created_by')->references('id')->on('employees')->nullOnDelete();
            $table->softDeletes();
            $table->timestamps();
        });

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('performance_actions');
    }
};
