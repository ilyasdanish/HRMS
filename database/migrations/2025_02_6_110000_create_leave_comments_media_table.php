<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateLeaveCommentsMediaTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('leave_comments_media', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('comment_id');
            // Foreign key constraints
            $table->foreign('comment_id')->references('id')->on('leave_comments')->onDelete('cascade');

            $table->string('file_path');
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
        Schema::dropIfExists('leave_comments_media');
    }
}
