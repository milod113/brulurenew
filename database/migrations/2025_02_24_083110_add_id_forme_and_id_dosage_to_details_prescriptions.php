<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('details_prescriptions', function (Blueprint $table) {
            $table->unsignedBigInteger('id_forme')->after('id_medicament');
            $table->unsignedBigInteger('id_dosage')->after('dosage');

            // Définition des clés étrangères
            $table->foreign('id_forme')->references('id')->on('formes_medicaments')->onDelete('cascade');
            $table->foreign('id_dosage')->references('id')->on('dosages_medicaments')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('details_prescriptions', function (Blueprint $table) {
            $table->dropForeign(['id_forme']);
            $table->dropForeign(['id_dosage']);
            $table->dropColumn(['id_forme', 'id_dosage']);
        });
    }
};
