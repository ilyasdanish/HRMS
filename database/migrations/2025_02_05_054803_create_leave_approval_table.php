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
        Schema::create('leave_approvals', function (Blueprint $table) {
            $table->id();
            $table->uuid('leave_id')->comment('Foreign Key (references leaves).');
            $table->foreign('leave_id')->references('id')->on('leaves')->cascadeOnDelete();

            $table->unsignedBigInteger('approver_id')->comment('Foreign Key (references users).');
            $table->foreign('approver_id')->references('id')->on('users')->cascadeOnDelete();

            $table->enum('status', ['pending', 'approved', 'rejected', 'canceled'])->default('pending')->comment('Status from approver.');
            $table->text('comments')->nullable()->comment('final comments on leave request.');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('leave_approvals');
    }
};
