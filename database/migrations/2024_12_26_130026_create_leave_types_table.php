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
        Schema::create('leave_types', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('name')->comment('Name of the leave type.');
            $table->text('description')->nullable()->comment('Description of the leave type.');
            $table->integer('allocation')->nullable()->comment('Number of days allocated.');
            $table->enum('renewal_period', ['daily', 'weekly', 'monthly', 'yearly', 'tenure'])->default('yearly')->comment('Renewal period.');
            $table->boolean('carryover_allowed')->default(false)->comment('Whether carryover is allowed.');
            $table->integer('max_carryover')->nullable()->comment('Maximum carryover days allowed.');
            $table->boolean('paid')->default(false)->comment('Whether the leave is paid.');
            $table->boolean('wfh')->default(false)->comment('Whether the leave is WFH.');
            $table->boolean('encashable')->default(false)->comment('Whether unused leaves can be encashed.');
            $table->boolean('status')->default(true)->comment('Status of the leave type.');
            $table->softDeletes(); // Add soft delete support
            $table->timestamps();
        });


        Schema::create('leave_conditions', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('leave_type_id')->nullable()->comment('Foreign Key (references leave_types).');
            $table->foreign('leave_type_id')->references('id')->on('leave_types')->cascadeOnDelete();

            $table->enum('gender', ['male', 'female', 'other'])->nullable()->comment('Gender-specific condition.');
            $table->integer('min_tenure')->nullable()->comment('Minimum months/years of service.');
            $table->boolean('approval_required')->default(true)->comment('Whether approval is required.');

            // Extended fields
            $table->integer('max_days_full_pay')->nullable()->comment('Max days with full pay.');
            $table->integer('max_days_half_pay')->nullable()->comment('Max days with half pay.');
            $table->integer('max_days_no_pay')->nullable()->comment('Max days without pay.');
            // Extended fields for Sick Leave
            $table->boolean('valid_during_probation')->default(false)->comment('Whether leave is allowed during probation.');
            $table->boolean('misconduct_disqualifies')->default(true)->comment('Whether misconduct disqualifies the employee.');
            $table->boolean('safety_violation_disqualifies')->default(true)->comment('Whether safety violations disqualify the employee.');
            $table->integer('report_within_days')->nullable()->comment('Days within which a medical report must be submitted.');

            // Extended fields for Parental Leave
            $table->integer('validity_period_days')->nullable()->comment('Validity period for availing leave in days.');
            $table->boolean('allow_multiple_instances')->default(false)->comment('If leave can be availed multiple times.');


            $table->json('extensions')->nullable()->comment('Conditions for extended leave (e.g., child disability).');
            $table->boolean('medical_certificate_required')->default(false)->comment('Whether a medical certificate is required.');

            // Add a religion column to specify the religion for Hajj Leave
            $table->string('religion')->nullable()->comment('Religion-specific condition for Hajj Leave.');

            $table->softDeletes(); // Add soft delete support
            $table->timestamps();
        });

        Schema::create('leave_condition_department', function (Blueprint $table) {
            $table->id();
            $table->uuid('leave_condition_id')->nullable()->comment('Foreign Key (references leave_conditions).');
            $table->foreign('leave_condition_id')->references('id')->on('leave_conditions')->cascadeOnDelete();

            $table->uuid('department_id')->nullable()->comment('Foreign Key (references departments).');
            $table->foreign('department_id')->references('id')->on('departments')->cascadeOnDelete();
        });

        Schema::create('leave_condition_position', function (Blueprint $table) {
            $table->id();
            $table->uuid('leave_condition_id')->nullable()->comment('Foreign Key (references leave_conditions).');
            $table->foreign('leave_condition_id')->references('id')->on('leave_conditions')->cascadeOnDelete();

            $table->uuid('position_id')->nullable()->comment('Foreign Key (references positions).');
            $table->foreign('position_id')->references('id')->on('positions')->cascadeOnDelete();
        });

        Schema::create('leave_condition_role', function (Blueprint $table) {
            $table->id();
            $table->uuid('leave_condition_id')->nullable()->comment('Foreign Key (references leave_conditions).');
            $table->foreign('leave_condition_id')->references('id')->on('leave_conditions')->cascadeOnDelete();

            $table->unsignedBigInteger('role_id')->nullable()->comment('Foreign Key (references roles).');
            $table->foreign('role_id')->references('id')->on('roles')->cascadeOnDelete();
        });

        Schema::create('leave_condition_employee', function (Blueprint $table) {
            $table->id();
            $table->uuid('leave_condition_id')->nullable()->comment('Foreign Key (references leave_conditions).');
            $table->foreign('leave_condition_id')->references('id')->on('leave_conditions')->cascadeOnDelete();

            $table->uuid('employee_id')->nullable()->comment('Foreign Key (references employees).');
            $table->foreign('employee_id')->references('id')->on('employees')->cascadeOnDelete();
        });

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('leave_condition_department');
        Schema::dropIfExists('leave_condition_position');
        Schema::dropIfExists('leave_condition_role');
        Schema::dropIfExists('leave_condition_employee');
        Schema::dropIfExists('leave_conditions');
        Schema::dropIfExists('leave_types');
    }
};
