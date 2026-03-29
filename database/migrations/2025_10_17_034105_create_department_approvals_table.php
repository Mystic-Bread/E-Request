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
        Schema::create('department_approvals', function (Blueprint $table) {
            $table->id();
            $table->foreignId('document_request_id')->constrained()->onDelete('cascade');
            $table->foreignId('department_account_id')->constrained()->onDelete('cascade');
            $table->enum('status', ['approved', 'rejected'])->default('approved');
            $table->text('notes')->nullable();
            $table->timestamps();
            
            // Ensure one approval per department per request
            $table->unique(['document_request_id', 'department_account_id'], 'dept_approvals_unique');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('department_approvals');
    }
};
