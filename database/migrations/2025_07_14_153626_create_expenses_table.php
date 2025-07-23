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
        if (!Schema::hasTable('expenses')) {
            Schema::create('expenses', function (Blueprint $table) {
                $table->id();
                $table->uuid()->unique(); // Unique identifier
                $table->uuid('employee_id')->nullable()->comment('Foreign Key (references employees).');
                $table->foreign('employee_id')->references('id')->on('employees')->nullOnDelete();
                $table->double('amount')->default(0.00)->nullable();
                $table->string('details', '300');
                $table->string('payment_mode', '100')->nullable();
                $table->date('date')->nullable();
                $table->unsignedBigInteger('category_id')->nullable()->comment('Foreign Key (references expense categories)');
                $table->foreign('category_id')->references('id')->on('expense_categories')->nullOnDelete();
                $table->unsignedBigInteger('user_id')->nullable()->comment('Foreign Key (references users)');
                $table->foreign('user_id')->references('id')->on('users')->nullOnDelete();
                $table->unsignedBigInteger('approver_id')->nullable()->comment('Foreign Key (references users)');
                $table->foreign('approver_id')->references('id')->on('users')->nullOnDelete();
                $table->foreignId('pay_id')->nullable()->comment('Foreign Key (payroll references)');
                $table->foreign('pay_id')->references('id')->on('payroll')->nullOnDelete();
                $table->date('applied_on')->nullable()->comment('Applied on');
                $table->integer('status')->default(0)->comment('Current status of the request.');
                $table->boolean('archived')->default(0)->comment('Is archived?');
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
        Schema::dropIfExists('expenses');
    }
};
