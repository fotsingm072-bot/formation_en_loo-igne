<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
   
      public function up(): void
{
    Schema::table('cours_apprenant', function (Blueprint $table) {
        $table->dateTime('payment_date')->nullable()->after('is_paid');
    });
}

public function down(): void
{
    Schema::table('cours_apprenant', function (Blueprint $table) {
        $table->dropColumn('payment_date');
    });
}

};
