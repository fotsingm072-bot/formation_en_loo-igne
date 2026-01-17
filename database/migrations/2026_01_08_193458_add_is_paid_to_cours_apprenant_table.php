<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
{
    \Illuminate\Support\Facades\Schema::table('cours_apprenant', function ($table) {
        $table->boolean('is_paid')->default(false);
    });
}

public function down(): void
{
    Schema::table('cours_apprenant', function ($table) {
        $table->dropColumn('is_paid');
    });
}

};
