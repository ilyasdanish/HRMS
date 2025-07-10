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
        Schema::create('employee_fields', function (Blueprint $table) {
            $table->id();
            $table->uuid()->unique();
            $table->string('name');       // e.g., employee_id
            $table->string('label');      // e.g., Employee ID
            $table->timestamps();
        });


        Schema::create('employee_fields_region', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('employee_fields_id')->nullable()->comment('Foreign Key (references employee fields).');
            $table->foreign('employee_fields_id')->references('id')->on('employee_fields')->cascadeOnDelete();

            $table->uuid('region_id')->nullable()->comment('Foreign Key (references regions).');
            $table->foreign('region_id')->references('id')->on('regions')->nullOnDelete();

            $table->boolean('is_visible')->default(true);
            $table->boolean('is_required')->default(false);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('employee_fields_region');
        Schema::dropIfExists('employee_fields');
    }
};
