<?php 

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('cours', function (Blueprint $table) {
            $table->id();

            // 🔹 Relations
            $table->foreignId('formation_id')->constrained()->cascadeOnDelete();
            $table->foreignId('formateur_id')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('matiere_id')->nullable()->constrained()->nullOnDelete();

            // 🔹 Infos du cours
            $table->string('titre');
            $table->text('description')->nullable();

            // 🔹 Planning
            $table->date('date')->nullable();
            $table->string('jour', 20)->nullable();
            $table->time('heure_debut')->nullable();
            $table->time('heure_fin')->nullable();

            // 🔹 Support pédagogique
            $table->enum('support_type', ['pdf', 'video'])->nullable();
            $table->string('support_path', 500)->nullable(); // chemin du fichier
            $table->unsignedBigInteger('support_size')->nullable(); // taille en bytes

            // 🔹 Ordre du cours
            $table->unsignedTinyInteger('ordre')->default(1);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('cours');
    }
};