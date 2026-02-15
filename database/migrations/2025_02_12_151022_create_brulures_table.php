<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateBruluresTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('brulures', function (Blueprint $table) {
            $table->id('brulure_id'); // Auto-incrementing primary key
            $table->unsignedBigInteger('hospitalisation_id'); // Foreign key
            $table->dateTime('date_accident');
            $table->string('lieu_accident');
            $table->string('cause_brulure');
            $table->string('agent_responsable');
            $table->string('duree_exposition')->nullable();
            $table->boolean('perte_connaissance')->default(false);
            $table->text('premiers_soins')->nullable();
            $table->boolean('refroidissement')->default(false);
            $table->boolean('antiseptiques')->default(false);
            $table->boolean('pansements_urgence')->default(false);
            $table->text('autres_gestes')->nullable();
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
        Schema::dropIfExists('brulures');
    }
}
