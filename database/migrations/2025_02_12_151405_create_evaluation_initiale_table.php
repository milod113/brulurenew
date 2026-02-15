<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateEvaluationInitialeTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('evaluation_initiale', function (Blueprint $table) {
            $table->id('evaluation_id'); // Auto-incrementing primary key
            $table->unsignedBigInteger('hospitalisation_id'); // Foreign key
            $table->dateTime('date_admission');
            $table->integer('score_glasgow')->nullable();
            $table->text('etat_general')->nullable();
            $table->string('tension_arterielle', 20)->nullable();
            $table->integer('frequence_cardiaque')->nullable();
            $table->integer('frequence_respiratoire')->nullable();
            $table->decimal('temperature_corporelle', 5, 2)->nullable();
            $table->decimal('saturation_o2', 5, 2)->nullable();
            $table->integer('douleur_eva')->nullable();
            $table->string('etat_psychologique', 255)->nullable();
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
        Schema::dropIfExists('evaluation_initiale');
    }
}
