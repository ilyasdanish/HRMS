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
        Schema::create('activities', function (Blueprint $table) {
            $table->id();
            $table->uuid()->unique(); // Unique identifier
            $table->string('title'); // Unique identifier
            $table->date('start_date')->nullable();
            $table->date('end_date')->nullable();
            $table->boolean('is_archived')->default(false);
            $table->timestamps();
        });

        Schema::create('activity_user_assignments', function (Blueprint $table) {
            $table->id();
            $table->uuid()->unique();
            $table->foreignId('activity_id')->constrained('activities')->onDelete('cascade');
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->timestamp('assigned_at')->nullable();
            $table->timestamp('submitted_at')->nullable();
            $table->timestamps();
        });

        Schema::create('activity_sections', function (Blueprint $table) {
            $table->id();
            $table->uuid()->unique();
            $table->string('title');
            $table->foreignId('assignment_id')->constrained('activity_user_assignments')->onDelete('cascade');
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->timestamps();
        });

        Schema::create('activity_section_tasks', function (Blueprint $table) {
            $table->id();
            $table->uuid()->unique();
            $table->string('title', 500);
            $table->foreignId('section_id')->constrained('activity_sections')->onDelete('cascade');
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->integer('menu_order')->default(0);
            $table->timestamps();
        });

        Schema::create('activity_ratings', function (Blueprint $table) {
            $table->id();
            $table->uuid()->unique();
            $table->foreignId('assignment_id')->constrained('activity_user_assignments')->onDelete('cascade');
            $table->foreignId('manager_id')->constrained('users')->onDelete('cascade');
            $table->decimal('rating');
            $table->text('comments')->nullable();
            $table->timestamp('rated_at')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('activity_section_tasks');
        Schema::dropIfExists('activity_sections');
        Schema::dropIfExists('activity_ratings');
        Schema::dropIfExists('activity_user_assignments');
        Schema::dropIfExists('activities');
    }
};
