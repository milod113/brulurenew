<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('burn_classifications', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('hospitalisation_id'); // Foreign key
            $table->decimal('surface_corporelle_brulee', 5, 2);
            $table->decimal('tete', 5, 2)->nullable();
            $table->decimal('cou', 5, 2)->nullable();
            $table->decimal('torse_ant', 5, 2)->nullable();
            $table->decimal('torse_post', 5, 2)->nullable();
            $table->decimal('abdomen', 5, 2)->nullable();
            $table->decimal('membre_sup', 5, 2)->nullable();
            $table->decimal('membre_inf', 5, 2)->nullable();
            $table->decimal('mains_pieds', 5, 2)->nullable();
            $table->decimal('perinee', 5, 2)->nullable();
            $table->decimal('score_glascow', 5, 2)->nullable();
            $table->boolean('brulures_voies_respiratoires')->default(false);
            $table->timestamps();
            $table->foreign('hospitalisation_id')->references('hospitalisation_id')->on('hospitalisations')->onDelete('cascade');


        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('burn_classifications');
    }
};
