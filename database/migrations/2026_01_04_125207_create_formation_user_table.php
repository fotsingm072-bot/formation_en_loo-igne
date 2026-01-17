<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('formation_user', function (Blueprint $table) {
            $table->id();

            // 🔹 Relations
            $table->foreignId('formation_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();

            // 🔹 Infos spécifiques
            $table->boolean('is_paid')->default(false);       // A payé ou pas
            $table->date('payment_date')->nullable();         // Date du paiement
            $table->unsignedTinyInteger('progress')->default(0); // % de progression

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('formation_user');
    }
};
