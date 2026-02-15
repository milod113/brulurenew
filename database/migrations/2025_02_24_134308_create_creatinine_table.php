<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up()
    {
        Schema::create('creatinine', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('hospitalisation_id'); // Relation avec hospitalisation
            $table->decimal('creatinine_value', 5, 2); // Créatinine en mg/dL
            $table->decimal('cockcroft_gault', 6, 2)->nullable(); // Résultat calculé
            $table->timestamps();

            // Clé étrangère
            $table->foreign('hospitalisation_id')->references('hospitalisation_id')->on('hospitalisations')->onDelete('cascade');
        });
    }

    public function down()
    {
        Schema::dropIfExists('creatinine');
    }
};
