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
        Schema::create('incidents', function (Blueprint $table) {
            $table->id();
            $table->uuid()->unique();
            $table->uuid('employee_id')->comment('Foreign Key (references employees).');
            $table->foreign('employee_id')->references('id')->on('employees')->cascadeOnDelete();
            $table->string('type')->nullable();
            $table->date('incident_date')->nullable();
            $table->time('incident_time')->nullable();
            $table->string('location')->nullable();
            $table->text('description')->nullable();
            $table->string('injured_body')->nullable();
            $table->text('injury_description')->nullable();
            $table->boolean('treatment')->default(0);
            $table->boolean('is_witnesses')->default(0);
            $table->text('treatment_description')->nullable();
            $table->boolean('is_reported_supervisor')->default(0);
            $table->boolean('is_return_work')->default(0);
            $table->text('return_work_description')->nullable();
            $table->unsignedBigInteger('user_id');
            $table->foreign('user_id')->references('id')->on('users');
            $table->unsignedBigInteger('approver_id')->nullable()->default(null);
            $table->foreign('approver_id')->references('id')->on('users')->nullOnDelete();
            $table->text('approver_comments')->nullable();
            $table->dateTime('approved_date')->nullable();
            $table->integer('status')->default(0);
            $table->timestamps();
        });

        Schema::create('incident_witness', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('incidents_id')->nullable()->comment('Foreign Key (references incidents).');
            $table->foreign('incidents_id')->references('id')->on('incidents')->cascadeOnDelete();

            $table->uuid('employee_id')->nullable()->comment('Foreign Key (references employees).');
            $table->foreign('employee_id')->references('id')->on('employees')->nullOnDelete();

        });

        Schema::create('incident_regions', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('incidents_id')->nullable()->comment('Foreign Key (references incidents).');
            $table->foreign('incidents_id')->references('id')->on('incidents')->cascadeOnDelete();

            $table->uuid('region_id')->nullable()->comment('Foreign Key (references regions).');
            $table->foreign('region_id')->references('id')->on('regions')->nullOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('incident_witness');
        Schema::dropIfExists('incident_regions');
        Schema::dropIfExists('incidents');
    }
};
