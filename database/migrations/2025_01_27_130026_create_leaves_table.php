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
        if (!Schema::hasTable('leaves')) {
            Schema::create('leaves', function (Blueprint $table) {
                $table->uuid('id')->primary(); // Unique identifier for the leave application
                $table->uuid('employee_id')->nullable()->comment('Foreign Key (references employees).');
                $table->foreign('employee_id')->references('id')->on('employees')->cascadeOnDelete();

                $table->uuid('leave_type_id')->nullable()->comment('Foreign Key (references leave_types).');
                $table->foreign('leave_type_id')->references('id')->on('leave_types')->cascadeOnDelete();

                $table->date('start_date')->comment('Start date of the leave.');
                $table->date('end_date')->comment('End date of the leave.');
                $table->date('submit_date')->comment('Date the application was submitted.');

                $table->date('approved_date')->nullable()->comment('Date the application was approved.');
                $table->json('approved_by')->nullable()->comment('Array of approvers (e.g., HR, Manager).');

                $table->enum('status', ['pending', 'approved', 'rejected', 'draft', 'canceled'])->default('pending')->comment('Current status of the application.');
                $table->text('reason')->nullable()->comment('Reason for the leave.');
                $table->enum('duration', ['full_day', 'half_day', 'first_half', 'second_half'])->default('full_day')->comment('Duration of the leave.');

                $table->softDeletes(); // Add soft delete support
                $table->timestamps();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('leaves');
    }
};
