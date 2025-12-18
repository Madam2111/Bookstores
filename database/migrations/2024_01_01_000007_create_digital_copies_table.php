<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('digital_copies', function (Blueprint $table) {
            $table->id();
            $table->foreignId('book_id')->constrained()->onDelete('cascade');
            $table->enum('format', ['pdf', 'epub', 'audiobook'])->default('pdf');
            $table->string('file_path');
            $table->string('file_size')->nullable();
            $table->integer('duration')->nullable()->comment('For audiobooks in seconds');
            $table->boolean('is_available')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('digital_copies');
    }
};


