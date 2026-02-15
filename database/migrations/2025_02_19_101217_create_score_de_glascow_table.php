<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateScoreDeGlascowTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('score_de_glascow', function (Blueprint $table) {
            $table->id(); // Primary key
            $table->unsignedBigInteger('hospitalisation_id'); // Foreign key
            $table->integer('ouverture_des_yeux')->nullable(); // Eye opening score (E)
            $table->integer('reponse_verbale')->nullable(); // Verbal response score (V)
            $table->integer('reponse_motrice')->nullable(); // Motor response score (M)
            $table->integer('score_total')->nullable(); // Total GCS score
            $table->timestamps(); // Created at and updated at timestamps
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
        Schema::dropIfExists('score_de_glascow');
    }
}
