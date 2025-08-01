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
        Schema::create('review_documents', function (Blueprint $table) {
            $table->id();
            $table->uuid()->unique();
            $table->foreignId('performance_review_id')->constrained('performance_reviews')->onDelete('cascade');
            $table->enum('document_type', ['self_assessment_pdf', 'manager_assessment_pdf', 'consolidated_report', 'development_plan', 'meeting_minutes', 'signed_review', 'goal_worksheet', 'custom'])->comment('Type of document');
            $table->string('document_name')->comment('Display name of document');
            $table->string('file_path')->comment('Storage path to document');
            $table->string('file_name')->comment('Original file name');
            $table->string('mime_type')->comment('File MIME type');
            $table->bigInteger('file_size')->comment('File size in bytes');
            $table->uuid('uploaded_by')->comment('User who uploaded the document');
            $table->foreign('uploaded_by')->references('uuid')->on('users')->cascadeOnDelete();
            $table->timestamp('uploaded_at')->useCurrent();
            $table->boolean('requires_signature')->default(false)->comment('Document requires digital signature');
            $table->boolean('is_final')->default(false)->comment('Final version of document');
            $table->integer('version')->default(1)->comment('Document version number');
            $table->text('description')->nullable()->comment('Document description');
            $table->json('metadata')->nullable()->comment('Additional document metadata');
            $table->softDeletes();
            $table->timestamps();

            // Indexes for performance
            $table->index(['performance_review_id', 'document_type']);
            $table->index(['uploaded_by', 'uploaded_at']);
        });

        Schema::create('review_document_signatures', function (Blueprint $table) {
            $table->id();
            $table->uuid()->unique();
            $table->foreignId('document_id')->constrained('review_documents')->onDelete('cascade');
            $table->uuid('signer_id')->comment('User who signed the document');
            $table->foreign('signer_id')->references('uuid')->on('users')->cascadeOnDelete();
            $table->enum('signer_role', ['employee', 'manager', 'hr', 'senior_management'])->comment('Role of person signing');
            $table->timestamp('signed_at');
            $table->string('signature_method')->default('digital')->comment('Method used for signature');
            $table->text('signature_data')->nullable()->comment('Signature image or data');
            $table->string('ip_address')->nullable()->comment('IP address when signed');
            $table->text('comments')->nullable()->comment('Comments added with signature');
            $table->boolean('is_valid')->default(true)->comment('Signature is valid');
            $table->timestamps();

            // Indexes for performance
            $table->index(['document_id', 'signer_role']);
            $table->index(['signer_id', 'signed_at']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('review_document_signatures');
        Schema::dropIfExists('review_documents');
    }
};