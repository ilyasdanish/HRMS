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
        Schema::create('promotions', function (Blueprint $table) {
            $table->id();
            $table->uuid()->unique();
            $table->uuid('employee_id')->comment('Foreign Key (references employees).');
            $table->foreign('employee_id')->references('id')->on('employees')->cascadeOnDelete();
            $table->unsignedBigInteger('user_id');
            $table->foreign('user_id')->references('id')->on('users');
            $table->unsignedBigInteger('approver_id')->nullable()->comment('Foreign Key (references users).');
            $table->boolean('status')->default(0);
            $table->uuid('from_department_id')->nullable()->comment('Foreign Key (references departments).');
            $table->uuid('to_department_id')->nullable()->comment('Foreign Key (references departments).');
            $table->uuid('from_position_id')->nullable()->comment('Foreign Key (references positions).');
            $table->uuid('to_position_id')->nullable()->comment('Foreign Key (references positions).');
            $table->double('salary_increment')->nullable()->default(null)->comment('Salary increment.');
            $table->date('promotion_date');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('promotions');
    }
};
