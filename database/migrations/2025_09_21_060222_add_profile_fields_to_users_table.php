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
        Schema::table('users', function (Blueprint $table) {
            $table->string('student_number')->nullable()->after('email');
            $table->text('address')->nullable()->after('student_number');
            $table->string('phone')->nullable()->after('address');
            $table->string('course')->nullable()->after('phone');
            $table->string('profile_picture')->nullable()->after('course');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['student_number', 'address', 'phone', 'course', 'profile_picture']);
        });
    }
};
