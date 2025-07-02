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
        Schema::create('advance_salaries', function (Blueprint $table) {
            $table->id();
            $table->uuid()->unique();
            $table->uuid('employee_id')->comment('Foreign Key (references employees).');
            $table->foreign('employee_id')->references('id')->on('employees')->cascadeOnDelete();
            $table->unsignedBigInteger('user_id')->nullable()->comment('Foreign Key (references users)');
            $table->foreign('user_id')->references('id')->on('users')->nullOnDelete();
            $table->foreignId('pay_id')->nullable()->comment('Foreign Key (payroll references)');
            $table->foreign('pay_id')->references('id')->on('payroll')->nullOnDelete();
            $table->string('status')->default('pending')->nullable()->comment('pending, approved, collected, paid');
            $table->double('amount')->nullable()->default(null)->comment('Amount.');
            $table->string('month')->nullable()->comment('Apply month');
            $table->string('notes')->nullable()->comment('Notes');
            $table->date('approved_on')->nullable()->comment('Approved date');
            $table->timestamps();
        });

        Schema::create('advance_salary_approvals', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('advance_salary_id')->comment('Foreign Key (references advance salaries).');
            $table->foreign('advance_salary_id')->references('id')->on('advance_salaries')->cascadeOnDelete();

            $table->unsignedBigInteger('approver_id')->comment('Foreign Key (references users).');
            $table->foreign('approver_id')->references('id')->on('users')->cascadeOnDelete();

            $table->enum('status', ['pending', 'approved', 'rejected', 'canceled'])->default('pending')->comment('Status from approver.');
            $table->text('comments')->nullable()->comment('final comments on advance request.');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('advance_salary_approvals');
        Schema::dropIfExists('advance_salaries');
    }
};
