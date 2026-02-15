<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSuiviParametresVitauxTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('suivi_parametres_vitaux', function (Blueprint $table) {
            $table->id('suivi_parametres_vitaux_id'); // Auto-incrementing primary key
            $table->unsignedBigInteger('hospitalisation_id'); // Foreign key
            $table->dateTime('date_heure');
            $table->string('tension_arterielle', 20)->nullable();
            $table->integer('frequence_cardiaque')->nullable();
            $table->integer('frequence_respiratoire')->nullable();
            $table->decimal('saturation_o2', 5, 2)->nullable();
            $table->string('diurese', 50)->nullable();
            $table->timestamps();

            // Foreign key constraint
            $table->foreign('hospitalisation_id')->references('hospitalisation_id')->on('hospitalisations')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('suivi_parametres_vitaux');
    }
}
