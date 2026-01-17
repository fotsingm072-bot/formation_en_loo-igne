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
    Schema::create('ressources', function (Blueprint $table) {
        $table->id();
        $table->foreignId('cours_id')->constrained()->onDelete('cascade');
        $table->string('titre');
        $table->text('description')->nullable();
        $table->enum('type', ['pdf', 'video', 'autre']);
        $table->string('fichier')->nullable();
        $table->string('nom_original')->nullable();
        $table->integer('taille')->nullable(); // en Ko
        $table->boolean('est_gratuit')->default(false);
        $table->integer('ordre')->default(0);
        $table->timestamps();
    });
}

    

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ressources');
    }
};
