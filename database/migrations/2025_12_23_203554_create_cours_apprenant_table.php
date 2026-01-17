<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
       Schema::create('cours_apprenant', function (Blueprint $table) {
        $table->id();
        $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
        $table->foreignId('cours_id')->constrained('cours')->onDelete('cascade');
        $table->boolean('termine')->default(false); // indique si le cours est terminé
        $table->timestamps();
    });
    }

    public function down(): void {
        Schema::dropIfExists('cours_apprenant');
    }
};
