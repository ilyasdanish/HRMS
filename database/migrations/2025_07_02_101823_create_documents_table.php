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
        Schema::create('documents', function (Blueprint $table) {
            $table->id();
            $table->uuid()->unique();
            $table->string('name');
            $table->string('type')->nullable();
            $table->unsignedBigInteger('user_id');
            $table->foreign('user_id')->references('id')->on('users');
            $table->integer('status')->default(0)->comment('0 => Draft, 1 => Published, 2 => Archived');
            $table->date('last_update');
            $table->timestamps();
        });

        Schema::create('document_regions', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('documents_id')->nullable()->comment('Foreign Key (references documents).');
            $table->foreign('documents_id')->references('id')->on('documents')->cascadeOnDelete();

            $table->uuid('region_id')->nullable()->comment('Foreign Key (references regions).');
            $table->foreign('region_id')->references('id')->on('regions')->cascadeOnDelete();
        });

        Schema::create('signed_documents', function (Blueprint $table) {
            $table->id();
            $table->uuid()->unique();
            $table->unsignedBigInteger('document_id')->nullable()->comment('Foreign Key (references documents).');
            $table->foreign('document_id')->references('id')->on('documents')->cascadeOnDelete();
            $table->unsignedBigInteger('user_id');
            $table->foreign('user_id')->references('id')->on('users');
            $table->integer('status')->default(0)->comment('0 => Pending, 1 => Completed, 2 => Rejected');
            $table->date('signed_date');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('signed_documents');
        Schema::dropIfExists('document_regions');
        Schema::dropIfExists('documents');
    }
};
