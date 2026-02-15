<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('hospitalisations', function (Blueprint $table) {
            $table->unsignedBigInteger('id_salle')->nullable(); // adjust position if needed
            $table->unsignedBigInteger('id_lit')->nullable()->after('id_salle');

            // If these are foreign keys:
            $table->foreign('id_salle')->references('id')->on('salles')->onDelete('set null');
            $table->foreign('id_lit')->references('id')->on('lits')->onDelete('set null');
        });
    }

    public function down(): void
    {
        Schema::table('hospitalisation', function (Blueprint $table) {
            $table->dropForeign(['id_salle']);
            $table->dropForeign(['id_lit']);
            $table->dropColumn(['id_salle', 'id_lit']);
        });
    }
};
