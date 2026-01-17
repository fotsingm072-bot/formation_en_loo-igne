<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('messages', function (Blueprint $table) {
            $table->id();

            // Expéditeur et destinataire
            $table->foreignId('sender_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('receiver_id')->constrained('users')->cascadeOnDelete();

            // Types (admin / formateur / apprenant)
            $table->enum('sender_type', ['admin','formateur','apprenant'])->default('apprenant');
            $table->enum('receiver_type', ['admin','formateur','apprenant'])->default('formateur');

            // Contenu
            $table->text('message');

            // Statut lecture
            $table->boolean('lu')->default(false);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('messages');
    }
};
