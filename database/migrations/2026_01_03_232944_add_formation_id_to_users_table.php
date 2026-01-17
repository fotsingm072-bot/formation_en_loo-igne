<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
   public function up()
{
    Schema::table('users', function (Blueprint $table) {
        $table->unsignedBigInteger('formation_id')->nullable()->after('role');

        // Optionnel si tu veux la relation avec formations
        $table->foreign('formation_id')->references('id')->on('formations')->onDelete('set null');
    });
}

public function down()
{
    Schema::table('users', function (Blueprint $table) {
        $table->dropForeign(['formation_id']);
        $table->dropColumn('formation_id');
    });
}
};
