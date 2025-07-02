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
        if (!Schema::hasTable('holidays')) {
            Schema::create('holidays', function (Blueprint $table) {
                $table->uuid('id')->primary(); // Unique identifier for the holiday application
                $table->string('name')->comment('Holiday name'); // Unique identifier for the holiday application

                $table->date('start_date')->comment('Start date of the holiday.');
                $table->date('end_date')->comment('End date of the holiday.');
                $table->text('description')->nullable()->comment('Short description for the holiday.');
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
        Schema::dropIfExists('holidays');
    }
};
