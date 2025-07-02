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
        Schema::create('company_newsletter', function (Blueprint $table) {
            $table->id();
            $table->uuid()->unique();
            $table->string('title');
            $table->unsignedBigInteger('template_id')->nullable();
            $table->foreign('template_id')->references('id')->on('templates')->nullOnDelete();  // Set to NULL on delete;;
            $table->dateTime('start')->nullable()->comment('Survey start date time');
            $table->dateTime('end')->nullable()->comment('Survey end date time');
            $table->unsignedBigInteger('user_id')->nullable()->comment('Foreign Key (references users)');
            $table->foreign('user_id')->references('id')->on('users')->nullOnDelete();
            $table->integer('status')->default(1)->comment('0 => Trash, 1 => Publish, 2 => Draft');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('company_newsletter');
    }
};
