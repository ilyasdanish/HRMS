<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateLeaveCommentsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('leave_comments', function (Blueprint $table) {

            $table->id();
            $table->unsignedBigInteger('user_id'); // Commenter
            $table->foreign('user_id')->references('id')->on('users')->cascadeOnDelete();

            $table->uuid('leave_id')->nullable()->comment('Foreign Key (references leaves).');
            $table->foreign('leave_id')->references('id')->on('leaves')->cascadeOnDelete();

            $table->unsignedBigInteger('parent_id')->nullable(); // Parent comment ID (nullable for top-level comments)
            $table->foreign('parent_id')->references('id')->on('leave_comments')->cascadeOnDelete();

            $table->text('body');
            $table->timestamps();

        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('leave_comments');
    }
}
