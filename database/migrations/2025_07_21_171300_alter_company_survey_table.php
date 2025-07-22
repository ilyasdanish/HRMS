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

        Schema::table('company_survey', function (Blueprint $table) {
            //
            $table->boolean('sent_to_employee')->default(0);
            $table->string('repeat_period')->nullable();
            $table->date('initial_sent_out_date')->nullable();
            $table->integer('visibility_days')->nullable();
        });

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('company_survey', function (Blueprint $table) {
            //
            $table->dropColumn('sent_to_employee'); // Drops the 'archived' column if rolled back
            $table->dropColumn('initial_sent_out_date'); // Drops the 'archived' column if rolled back
            $table->dropColumn('repeat_period'); // Drops the 'archived' column if rolled back
            $table->dropColumn('visibility_days'); // Drops the 'archived' column if rolled back
        });

    }
};
