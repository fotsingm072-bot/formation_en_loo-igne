<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('formations', function (Blueprint $table) {
            $table->string('duree')->nullable()->after('description'); // Ex: "6 mois"
            $table->string('niveau')->default('Débutant')->after('duree');
            $table->string('image')->nullable()->after('niveau');
            $table->text('objectifs')->nullable()->after('image');
            $table->text('prerequis')->nullable()->after('objectifs');
            $table->string('categorie')->default('Autre')->after('prerequis');
            $table->boolean('is_active')->default(true)->after('categorie');
            $table->integer('max_apprenants')->nullable()->after('is_active');
        });
    }

    public function down(): void
    {
        Schema::table('formations', function (Blueprint $table) {
            $table->dropColumn([
                'duree', 'niveau', 'image', 
                'objectifs', 'prerequis', 'categorie', 
                'is_active', 'max_apprenants'
            ]);
        });
    }
};