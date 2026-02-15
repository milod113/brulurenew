<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateEvaluationRespiratoireTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('evaluation_respiratoire', function (Blueprint $table) {
            $table->id('evaluation_respiratoire_id'); // Auto-incrementing primary key
            $table->unsignedBigInteger('hospitalisation_id'); // Foreign key
            $table->boolean('signes_brulure_voies_aeriennes')->default(false);
            $table->boolean('signe_suie')->default(false);
            $table->boolean('enrouement')->default(false);
            $table->boolean('dyspnee')->default(false);
            $table->boolean('oxygénotherapie')->default(false);
            $table->string('oxygénotherapie_debit', 50)->nullable();
            $table->boolean('toux_productive')->default(false);
            $table->text('gaz_du_sang')->nullable();
            $table->text('radiographie_thoracique')->nullable();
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
        Schema::dropIfExists('evaluation_respiratoire');
    }
}
