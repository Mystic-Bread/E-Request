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
        Schema::create('documents', function (Blueprint $table) {
            $table->id();
            $table->string('key')->unique(); // e.g., 'diploma_replacement', 'form_137'
            $table->string('name');
            $table->text('description');
            $table->decimal('price', 8, 2);
            $table->json('requirements');
            $table->string('processing_time');
            $table->string('icon')->default('fas fa-folder');
            $table->string('color')->default('bg-yellow-400');
            $table->string('file_path')->nullable(); // Path to uploaded document file/image
            $table->string('file_name')->nullable();
            $table->string('file_type')->nullable();
            $table->integer('file_size')->nullable();
            $table->boolean('is_active')->default(true);
            $table->integer('sort_order')->default(0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('documents');
    }
};
