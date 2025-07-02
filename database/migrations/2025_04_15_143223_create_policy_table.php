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
        Schema::create('policy', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('name');
            $table->unsignedBigInteger('user_id');
            $table->foreign('user_id')->references('id')->on('users');
            $table->boolean('status')->default(0);
            $table->date('date')->nullable();
            $table->timestamps();
        });

        Schema::create('policy_department', function (Blueprint $table) {
            $table->id();
            $table->uuid('policy_id')->nullable()->comment('Foreign Key (references policy).');
            $table->foreign('policy_id')->references('id')->on('policy')->cascadeOnDelete();

            $table->uuid('department_id')->nullable()->comment('Foreign Key (references departments).');
            $table->foreign('department_id')->references('id')->on('departments')->cascadeOnDelete();
        });

        Schema::create('policy_position', function (Blueprint $table) {
            $table->id();
            $table->uuid('policy_id')->nullable()->comment('Foreign Key (references policy).');
            $table->foreign('policy_id')->references('id')->on('policy')->cascadeOnDelete();

            $table->uuid('position_id')->nullable()->comment('Foreign Key (references positions).');
            $table->foreign('position_id')->references('id')->on('positions')->cascadeOnDelete();
        });

        Schema::create('policy_employee', function (Blueprint $table) {
            $table->id();
            $table->uuid('policy_id')->nullable()->comment('Foreign Key (references policy).');
            $table->foreign('policy_id')->references('id')->on('policy')->cascadeOnDelete();

            $table->uuid('employee_id')->nullable()->comment('Foreign Key (references employees).');
            $table->foreign('employee_id')->references('id')->on('employees')->cascadeOnDelete();
        });

        Schema::create('policy_region', function (Blueprint $table) {
            $table->id();
            $table->uuid('policy_id')->nullable()->comment('Foreign Key (references policy).');
            $table->foreign('policy_id')->references('id')->on('policy')->cascadeOnDelete();

            $table->uuid('region_id')->nullable()->comment('Foreign Key (references regions).');
            $table->foreign('region_id')->references('id')->on('regions')->cascadeOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('policy_region');
        Schema::dropIfExists('policy_employee');
        Schema::dropIfExists('policy_position');
        Schema::dropIfExists('policy_department');
        Schema::dropIfExists('policy');
    }
};
