<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('trades', function (Blueprint $table) {
            $table->id();
            // Хто пропонує обмін
            $table->foreignId('sender_id')->constrained('users')->onDelete('cascade');
            // Кому пропонують обмін
            $table->foreignId('receiver_id')->constrained('users')->onDelete('cascade');
            // Яку картку віддають
            $table->foreignId('offered_card_id')->constrained('cards')->onDelete('cascade');
            // Яку картку хочуть отримати взамін
            $table->foreignId('requested_card_id')->constrained('cards')->onDelete('cascade');
            // Статус обміну: pending (очікує), accepted (прийнято), declined (відхилено)
            $table->string('status')->default('pending');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('trades');
    }
};