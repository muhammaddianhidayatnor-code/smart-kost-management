<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('bills', function (Blueprint $table) {
            $table->id();
            $table->foreignId('booking_id')->constrained()->restrictOnDelete();
            $table->string('period', 7);
            $table->unsignedInteger('amount');
            $table->date('due_date');
            $table->string('status', 10)->default('belum');
            $table->timestamps();

            $table->unique(['booking_id', 'period']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bills');
    }
};