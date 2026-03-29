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
        Schema::table('document_requests', function (Blueprint $table) {
            $table->foreignId('department_account_id')->nullable()->constrained()->onDelete('set null');
            $table->string('requested_by')->default('student'); // 'student' or 'department'
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('document_requests', function (Blueprint $table) {
            $table->dropForeign(['department_account_id']);
            $table->dropColumn(['department_account_id', 'requested_by']);
        });
    }
};
