<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('books', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('isbn')->unique()->nullable();
            $table->text('description');
            $table->string('cover_image')->nullable();
            $table->foreignId('category_id')->constrained()->onDelete('cascade');
            $table->year('publication_year')->nullable();
            $table->string('publisher')->nullable();
            $table->string('language')->default('en');
            $table->integer('pages')->nullable();
            $table->decimal('price', 10, 2)->default(0);
            $table->boolean('is_digital_available')->default(false);
            $table->boolean('is_physical_available')->default(false);
            $table->enum('status', ['active', 'inactive', 'archived'])->default('active');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('books');
    }
};


