<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSortieRehabilitationTable extends Migration
{
    public function up()
    {
        Schema::create('SortieRehabilitation', function (Blueprint $table) {
            $table->id('sortie_rehabilitation_id'); // Auto-incrementing ID
            $table->unsignedBigInteger('hospitalisation_id'); // Foreign key
            $table->date('date_sortie_prevue');
            $table->text('recommandations_sortie')->nullable();
            $table->text('soins_domicile')->nullable();
            $table->text('rendez_vous_controle')->nullable();
            $table->string('contact_complication', 20)->nullable();
            $table->text('rehabilitation_envisagee')->nullable();
            $table->text('criteres_sortie')->nullable();
            $table->text('instructions_sortie')->nullable();
            $table->text('surveillance_complications')->nullable();
            $table->foreign('hospitalisation_id')->references('hospitalisation_id')->on('hospitalisations')->onDelete('cascade');
        });
    }

    public function down()
    {
        Schema::dropIfExists('SortieRehabilitation');
    }
}
