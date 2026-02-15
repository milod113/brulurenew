<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateRendezVousTable extends Migration
{
    public function up()
    {
        Schema::create('rendez_vous', function (Blueprint $table) {
            $table->id();

            // Créer la colonne d'abord
            $table->unsignedBigInteger('hospitalisation_id');

            // Puis ajouter la contrainte
            $table->foreign('hospitalisation_id')
                ->references('hospitalisation_id')
                ->on('hospitalisations')
                ->onDelete('cascade');

            $table->foreignId('doctor_id')->nullable()->constrained('users')->onDelete('set null');
            $table->date('date_rendez_vous');
            $table->time('heure_rendez_vous')->nullable();
            $table->string('motif')->nullable();
            $table->enum('statut', ['en_attente', 'confirmé', 'annulé', 'terminé'])->default('en_attente');
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('rendez_vous');
    }
}
