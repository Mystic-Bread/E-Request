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
        Schema::table('student_clearance_uploads', function (Blueprint $table) {
            $table->foreignId('document_request_id')->nullable()->after('user_id')->constrained()->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('student_clearance_uploads', function (Blueprint $table) {
            $table->dropForeign(['document_request_id']);
            $table->dropColumn('document_request_id');
        });
    }
};