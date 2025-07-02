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
        if (!Schema::hasTable('payroll')) {
            Schema::create('payroll', function (Blueprint $table) {
                $table->id();
                $table->uuid()->unique();
                $table->string('name');
                $table->date('approved_date')->nullable();
                $table->date('generated_date');
                $table->integer('user_id')->comment('Created by (e.g., HR, Manager).');
                $table->integer('status')->default(0)->comment('0 Pending, 1 Approved, 2 Rejected');
                $table->unsignedBigInteger('approver_id')->nullable()->comment('Foreign Key (references users).');
                $table->foreign('approver_id')->references('id')->on('users')->nullOnDelete();
                $table->uuid('region_id')->nullable()->comment('Foreign Key (references regions).');
                $table->foreign('region_id')->references('id')->on('regions')->nullOnDelete();
                $table->softDeletes();
                $table->timestamps();

                // 👇 Composite unique constraint here:
                $table->unique(['name', 'region_id']);
            });

        }

        if (!Schema::hasTable('payroll_metas')) {
            Schema::create('payroll_metas', function (Blueprint $table) {
                $table->id();
                $table->foreignId('pay_id')->nullable()->index();
                $table->foreign('pay_id')->references('id')->on('payroll')->cascadeOnDelete();
                $table->string('meta_key')->comment('Meta key.');
                $table->text('meta_value')->nullable()->comment('Meta value');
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
        Schema::dropIfExists('payroll_metas');
        Schema::dropIfExists('payroll');
    }
};
