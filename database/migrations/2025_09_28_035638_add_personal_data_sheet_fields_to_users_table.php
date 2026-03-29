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
            $table->string('school_year')->nullable();
            $table->string('semester')->nullable();
            $table->string('student_type')->nullable();
            $table->string('last_name')->nullable();
            $table->string('first_name')->nullable();
            $table->string('middle_name')->nullable();
            $table->date('date_of_birth')->nullable();
            $table->string('place_of_birth')->nullable();
            $table->string('sex')->nullable();
            $table->integer('age')->nullable();
            $table->string('civil_status')->nullable();
            $table->text('city_address')->nullable();
            $table->string('parent_spouse')->nullable();
            $table->text('parent_spouse_address')->nullable();
            $table->string('emergency_contact')->nullable();
            $table->string('emergency_telephone')->nullable();
            $table->string('elementary_school')->nullable();
            $table->string('elementary_address')->nullable();
            $table->string('elementary_year')->nullable();
            $table->string('high_school_school')->nullable();
            $table->string('high_school_address')->nullable();
            $table->string('high_school_year')->nullable();
            $table->string('year_level')->nullable();
            $table->string('section')->nullable();
            $table->string('maiden_last_name')->nullable();
            $table->string('maiden_first_name')->nullable();
            $table->string('maiden_middle_name')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'school_year', 'semester', 'student_type', 'last_name', 'first_name', 'middle_name',
                'date_of_birth', 'place_of_birth', 'sex', 'age', 'civil_status', 'city_address',
                'parent_spouse', 'parent_spouse_address', 'emergency_contact', 'emergency_telephone',
                'elementary_school', 'elementary_address', 'elementary_year', 'high_school_school',
                'high_school_address', 'high_school_year', 'year_level', 'section',
                'maiden_last_name', 'maiden_first_name', 'maiden_middle_name'
            ]);
        });
    }
};
