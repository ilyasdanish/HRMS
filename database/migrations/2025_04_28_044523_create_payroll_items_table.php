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
        Schema::create('payroll_items', function (Blueprint $table) {
            $table->id();
            $table->uuid()->unique();
            $table->uuid('employee_id')->comment('Foreign Key (references employees).');
            $table->foreign('employee_id')->references('id')->on('employees')->cascadeOnDelete();
            $table->unsignedBigInteger('user_id')->nullable()->comment('Foreign Key (references users)');
            $table->foreign('user_id')->references('id')->on('users')->nullOnDelete();
            $table->foreignId('pay_id')->nullable()->comment('Foreign Key (payroll references)');
            $table->foreign('pay_id')->references('id')->on('payroll')->nullOnDelete();
            $table->enum('status', ['Pending', 'Collected', 'Paid'])->default('Pending')->nullable()->comment('Pending, Collected, Paid');
            $table->enum('type', ['Addition', 'Deduction', 'Overtime'])->nullable()->comment('Addition, Deduction, Overtime');
            $table->double('amount')->nullable()->default(null)->comment('Amount.');
            $table->string('month')->nullable()->comment('Apply month');
            $table->string('reason')->nullable()->comment('Reason');
            $table->date('applied_on')->nullable()->comment('Applied on');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('payroll_items');
    }
};
