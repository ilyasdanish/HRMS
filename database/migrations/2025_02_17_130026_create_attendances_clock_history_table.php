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
        if (!Schema::hasTable('attendance_clock_history')) {
            Schema::create('attendance_clock_history', function (Blueprint $table) {
                $table->id('id');
                $table->uuid('attendance_id');
                $table->time('clock')->nullable(false);
                $table->json('extra_info')->nullable();
                $table->foreign('attendance_id')->references('id')->on('attendances')->cascadeOnDelete();
                $table->softDeletes();
                $table->timestamps();
            });
        }

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('attendance_clock_history');
    }
};
