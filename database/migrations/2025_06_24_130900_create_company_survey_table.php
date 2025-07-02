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
            $table->unsignedBigInteger('user_id')->nullable()->comment('Foreign Key (references users)');
            $table->foreign('user_id')->references('id')->on('users')->nullOnDelete();
            $table->integer('status')->default(0)->comment('0 => Pending, 1 => Published, 2 => Draft, 3 => Archived');
            $table->json('form_data')->nullable();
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
