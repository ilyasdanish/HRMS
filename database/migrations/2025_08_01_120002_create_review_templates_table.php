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
        Schema::create('review_templates', function (Blueprint $table) {
            $table->id();
            $table->uuid()->unique();
            $table->string('name')->comment('Template name');
            $table->text('description')->nullable()->comment('Template description');
            $table->enum('type', ['self_assessment', 'manager_assessment', 'peer_feedback', 'customer_feedback'])->comment('Template type');
            $table->boolean('is_active')->default(true)->comment('Template is active/inactive');
            $table->boolean('is_default')->default(false)->comment('Default template for type');
            $table->integer('sort_order')->default(0)->comment('Display order');
            $table->timestamps();
        });

        Schema::create('review_template_categories', function (Blueprint $table) {
            $table->id();
            $table->uuid()->unique();
            $table->foreignId('template_id')->constrained('review_templates')->onDelete('cascade');
            $table->string('category_name')->comment('Category name (e.g., Job-Specific Performance)');
            $table->text('category_description')->nullable()->comment('Category description');
            $table->integer('sort_order')->default(0)->comment('Display order within template');
            $table->boolean('is_required')->default(true)->comment('Category is required');
            $table->timestamps();
        });

        Schema::create('review_template_criteria', function (Blueprint $table) {
            $table->id();
            $table->uuid()->unique();
            $table->foreignId('category_id')->constrained('review_template_categories')->onDelete('cascade');
            $table->string('criteria_name')->comment('Criteria name (e.g., Technical Skills & Knowledge)');
            $table->text('criteria_description')->nullable()->comment('Detailed criteria description');
            $table->text('rating_scale_description')->nullable()->comment('What each rating level means');
            $table->integer('sort_order')->default(0)->comment('Display order within category');
            $table->boolean('is_required')->default(true)->comment('Criteria requires rating');
            $table->boolean('allows_comments')->default(true)->comment('Allows text comments');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('review_template_criteria');
        Schema::dropIfExists('review_template_categories');
        Schema::dropIfExists('review_templates');
    }
};