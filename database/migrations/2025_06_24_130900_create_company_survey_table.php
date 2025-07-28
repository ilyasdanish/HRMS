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
        Schema::create('company_survey', function (Blueprint $table) {
            $table->id();
            $table->uuid()->unique();
            $table->string('title');
            $table->unsignedBigInteger('template_id')->nullable();
            $table->foreign('template_id')->references('id')->on('templates')->nullOnDelete();  // Set to NULL on delete;;
            $table->date('start')->nullable()->comment('Survey start date');
            $table->date('end')->nullable()->comment('Survey end date');
            $table->boolean('sent_to_employee')->default(0);
            $table->string('repeat_period')->nullable();
            $table->date('initial_sent_out_date')->nullable();
            $table->integer('visibility_days')->nullable();
            $table->unsignedBigInteger('user_id')->nullable()->comment('Foreign Key (references users)');
            $table->foreign('user_id')->references('id')->on('users')->nullOnDelete();
            $table->integer('status')->default(0)->comment('0 => Pending, 1 => Published, 2 => Draft, 3 => Archived');
            $table->json('form_data')->nullable();
            $table->timestamps();
        });

        Schema::create('survey_user_assignments', function (Blueprint $table) {
            $table->id();
            $table->uuid()->unique(); // Unique identifier
            $table->unsignedBigInteger('survey_id');
            $table->foreign('survey_id')->references('id')->on('company_survey')->onDelete('cascade');
            $table->unsignedBigInteger('user_id');
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
            $table->timestamp('assigned_at');
            $table->timestamp('due_date')->nullable();
            $table->timestamp('submitted_at')->nullable();
            $table->unsignedInteger('repeat_batch')->default(1);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('company_survey_form_data', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('survey_id');
            $table->foreign('survey_id')->references('id')->on('company_survey')->onDelete('cascade');
            $table->string('label_name')->nullable(false);
            $table->string('label')->nullable();
            $table->text('value')->nullable();
            $table->unsignedBigInteger('user_id');
            $table->foreign('user_id')->references('id')->on('users');
            $table->unsignedBigInteger('assignment_id');
            $table->foreign('assignment_id')->references('id')->on('survey_user_assignments')->onDelete('cascade');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('company_survey_form_data');
        Schema::dropIfExists('company_survey');
    }
};
