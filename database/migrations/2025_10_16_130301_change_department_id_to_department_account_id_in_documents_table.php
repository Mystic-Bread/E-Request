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
        Schema::table('documents', function (Blueprint $table) {
            // Drop the old foreign key and column
            $table->dropForeign(['department_id']);
            $table->dropColumn('department_id');
            
            // Add the new column
            $table->foreignId('department_account_id')->nullable()->constrained('department_accounts')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('documents', function (Blueprint $table) {
            // Drop the new foreign key and column
            $table->dropForeign(['department_account_id']);
            $table->dropColumn('department_account_id');
            
            // Add back the old column
            $table->foreignId('department_id')->nullable()->constrained('departments')->onDelete('set null');
        });
    }
};
