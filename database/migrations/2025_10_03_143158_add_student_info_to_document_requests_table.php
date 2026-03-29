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
            $table->string('student_number')->nullable()->after('user_id');
            $table->string('email')->nullable()->after('student_number');
            $table->string('contact_no')->nullable()->after('email');
            $table->string('surname')->nullable()->after('contact_no');
            $table->string('first_name')->nullable()->after('surname');
            $table->string('middle_initial')->nullable()->after('first_name');
            $table->string('course_program')->nullable()->after('middle_initial');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('document_requests', function (Blueprint $table) {
            $table->dropColumn([
                'student_number',
                'email', 
                'contact_no',
                'surname',
                'first_name',
                'middle_initial',
                'course_program'
            ]);
        });
    }
};