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
        Schema::create('checklists', function (Blueprint $table) {
            $table->id();
            $table->uuid()->unique();
            $table->string('title');
            $table->unsignedBigInteger('user_id')->nullable()->comment('Foreign Key (references users)');
            $table->foreign('user_id')->references('id')->on('users')->nullOnDelete();
            $table->timestamps();
        });

        Schema::create('checklist_sections', function (Blueprint $table) {
            $table->id();
            $table->uuid()->unique();
            $table->string('name');
            $table->unsignedBigInteger('checklist_id')->nullable()->comment('Foreign Key (references checklists)');
            $table->foreign('checklist_id')->references('id')->on('checklists')->cascadeOnDelete();
            $table->unsignedBigInteger('user_id')->nullable()->comment('Foreign Key (references users)');
            $table->foreign('user_id')->references('id')->on('users')->nullOnDelete();
            $table->timestamps();
        });

        Schema::create('checklist_todos', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('checklist_section_id')->comment('Foreign Key (references checklist sections)');
            $table->foreign('checklist_section_id')->references('id')->on('checklist_sections')->cascadeOnDelete();
            $table->string('question')->nullable(false);
            $table->integer('menu_order')->default(0);
            $table->boolean('checked')->default(0);
            $table->unsignedBigInteger('user_id')->nullable()->comment('Foreign Key (references users)');
            $table->foreign('user_id')->references('id')->on('users')->nullOnDelete();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('checklist_todos');
        Schema::dropIfExists('checklist_sections');
        Schema::dropIfExists('checklists');
    }
};
