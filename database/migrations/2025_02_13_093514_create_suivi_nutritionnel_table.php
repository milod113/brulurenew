<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSuiviNutritionnelTable extends Migration
{
    public function up()
    {
        Schema::create('SuiviNutritionnel', function (Blueprint $table) {
            $table->id('suivi_nutritionnel_id'); // Auto-incrementing ID
            $table->unsignedBigInteger('hospitalisation_id')->nullable(); // Foreign key
            $table->dateTime('date_heure');
            $table->text('etat_nutritionnel');
            $table->string('besoin_calorique', 50);
            $table->text('supplementation_proteique')->nullable();
            $table->text('support_nutritionnel')->nullable();
            $table->foreign('hospitalisation_id')->references('hospitalisation_id')->on('hospitalisations')->onDelete('cascade');
        });
    }

    public function down()
    {
        Schema::dropIfExists('SuiviNutritionnel');
    }
}
