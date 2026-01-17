<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('questions_cours', function (Blueprint $table) {
            $table->id();
            $table->foreignId('cours_id')->constrained('cours')->onDelete('cascade');
            $table->foreignId('apprenant_id')->constrained('users')->onDelete('cascade');
            $table->text('question');
            $table->text('reponse')->nullable();
            $table->foreignId('formateur_id')->nullable()->constrained('users')->onDelete('set null');
            $table->timestamp('repondu_at')->nullable();
            $table->boolean('is_public')->default(true); // Visible par tous les apprenants du cours
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('questions_cours');
    }
};