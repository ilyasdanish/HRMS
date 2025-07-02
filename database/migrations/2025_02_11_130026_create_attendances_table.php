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
        if (!Schema::hasTable('attendances')) {
            Schema::create('attendances', function (Blueprint $table) {
                $table->uuid('id')->primary();
                $table->uuid('employee_id');
                $table->date('date');
                $table->time('clock_in')->nullable();
                $table->time('clock_out')->nullable();
                $table->decimal('total_hours', 5, 2)->nullable();
                $table->string('location')->nullable();
                $table->integer('created_by')->nullable()->comment('null means biometrics device');
                $table->integer('status')->default(0)->comment('0 Absent, 1 Present, 2 On leave, 3 WFH');
                $table->foreign('employee_id')->references('id')->on('employees')->cascadeOnDelete();
                $table->softDeletes();
                $table->timestamps();

                // Add unique constraint to prevent duplicate entries for the same employee on the same date
                $table->unique(['employee_id', 'date'], 'unique_employee_date');
            });
        }

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('attendances');
    }
};
