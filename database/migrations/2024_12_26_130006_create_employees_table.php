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
        Schema::create('employees', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('employment_id')->comment('Employee Id.');
            $table->string('first_name')->comment('First name of the employee.');
            $table->string('middle_name')->nullable()->comment('Middle name of the employee.');
            $table->string('last_name')->comment('Last name of the employee.');
            $table->boolean('status')->comment('Status of the employee.')->default(1);
            $table->softDeletes(); // Add soft delete support
            $table->timestamps();
        });

        Schema::create('employees_meta', function (Blueprint $table) {
            $table->id();
            $table->uuid('employee_id')->nullable()->comment('Foreign Key (references employees).');
            $table->foreign('employee_id')->references('id')->on('employees')->cascadeOnDelete();
            $table->string('meta_key')->comment('Meta key.');
            $table->text('meta_value')->nullable()->comment('Meta value');
            $table->softDeletes(); // Add soft delete support
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('employees_meta');
        Schema::dropIfExists('employees');
    }
};
