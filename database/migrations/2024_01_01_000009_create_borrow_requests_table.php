<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('borrow_requests', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->foreignId('book_id')->constrained()->onDelete('cascade');
            $table->foreignId('digital_copy_id')->nullable()->constrained('digital_copies')->onDelete('cascade');
            $table->foreignId('physical_copy_id')->nullable()->constrained('physical_copies')->onDelete('cascade');
            $table->enum('type', ['digital', 'physical'])->default('digital');
            $table->enum('status', ['pending', 'approved', 'active', 'returned', 'overdue', 'cancelled'])->default('pending');
            $table->date('borrow_date')->nullable();
            $table->date('due_date')->nullable();
            $table->date('return_date')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('borrow_requests');
    }
};


