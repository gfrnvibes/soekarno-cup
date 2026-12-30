<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tournament_documents', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('category')->default('regulasi'); // regulasi, formulir, panduan, lainnya
            $table->text('description')->nullable();
            $table->string('file_path');
            $table->unsignedInteger('download_count')->default(0);
            $table->integer('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tournament_documents');
    }
};
