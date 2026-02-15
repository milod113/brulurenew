<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('hospitalisation_histories', function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger('hospitalisation_id');
            $table->unsignedBigInteger('doctor_id')->nullable(); // vers la table users ou future table doctors
            $table->text('motif_sortie')->nullable();
            $table->date('date_sortie')->nullable();

            $table->timestamps();

            $table->foreign('hospitalisation_id')
                  ->references('hospitalisation_id')->on('hospitalisations')
                  ->onDelete('cascade');

            $table->foreign('doctor_id')
                  ->references('id')->on('users') // ou 'doctors' si tu as une table séparée
                  ->onDelete('set null');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('hospitalisation_histories');
    }
};
