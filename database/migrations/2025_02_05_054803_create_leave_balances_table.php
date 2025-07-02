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
        Schema::create('leave_balances', function (Blueprint $table) {
            $table->id();
            $table->uuid('employee_id')->comment('Foreign Key (references employees).');
            $table->foreign('employee_id')->references('id')->on('employees')->cascadeOnDelete();

            $table->uuid('leave_type_id')->comment('Foreign Key (references leave_types).');
            $table->foreign('leave_type_id')->references('id')->on('leave_types')->cascadeOnDelete();

            $table->integer('balance')->default(0)->comment('Remaining leave balance.');
            $table->boolean('tenure_granted')->default(false)->comment('If type has in whole tenure.');
            $table->integer('used')->default(0)->comment('Leave days used.');

            $table->date('last_updated')->nullable()->comment('Last updated date of the leave balance.');

            $table->timestamps();
        });

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('leave_balances');
    }
};
