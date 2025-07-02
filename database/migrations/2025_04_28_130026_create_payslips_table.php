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
        if (!Schema::hasTable('payslips')) {
            Schema::create('payslips', function (Blueprint $table) {
                $table->id();
                $table->uuid()->unique();
                $table->foreignId('pay_id')->nullable()->index();
                $table->foreign('pay_id')->references('id')->on('payroll')->cascadeOnDelete();
                $table->integer('status')->nullable()->comment('0 Pending, 1 Paid');
                $table->uuid('employee_id')->nullable()->comment('Foreign Key (references employees).');
                $table->foreign('employee_id')->references('id')->on('employees')->nullOnDelete();
                $table->softDeletes();
                $table->timestamps();

                // Add unique constraint to prevent duplicate entries for the same employee on the same date
                $table->unique(['employee_id', 'pay_id'], 'unique_employee_date');
            });
        }

        if (!Schema::hasTable('payslip_meta')) {
            Schema::create('payslip_meta', function (Blueprint $table) {
                $table->id();
                $table->foreignId('payslip_id')->nullable()->index();
                $table->foreign('payslip_id')->references('id')->on('payslips')->cascadeOnDelete();
                $table->string('meta_key')->comment('Meta key.');
                $table->text('meta_value')->nullable()->comment('Meta value');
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
        Schema::dropIfExists('payslip_meta');
        Schema::dropIfExists('payslips');
    }
};
