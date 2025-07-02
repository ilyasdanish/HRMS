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
        Schema::table('permissions', function (Blueprint $table) {
            //
            $table->string('title')->nullable()->after('name'); // Adds a nullable 'title' column
            $table->string('group_name')->nullable()->after('title'); // Adds a nullable 'group_name' column
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('permissions', function (Blueprint $table) {
            //
            $table->dropColumn('title'); // Drops the 'title' column if rolled back
            $table->dropColumn('group_name'); // Drops the 'group_name' column if rolled back
        });
    }
};
