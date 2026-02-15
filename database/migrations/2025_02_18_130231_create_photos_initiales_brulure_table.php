<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePhotosInitialesBrulureTable extends Migration
{
    public function up()
    {
        Schema::create('photos_initiales_brulure', function (Blueprint $table) {
            $table->id(); // Auto-incrementing ID
            $table->unsignedBigInteger('hospitalisation_id'); // Foreign key
            $table->string('tete')->nullable();
            $table->string('cou')->nullable();
            $table->string('torse_ant')->nullable();
            $table->string('torse_post')->nullable();
            $table->string('abdomen')->nullable();
            $table->string('membre_sup')->nullable();
            $table->string('membre_inf')->nullable();
            $table->string('mains_pieds')->nullable();
            $table->string('perinee')->nullable();
            $table->timestamps(); // created_at and updated_at
            $table->foreign('hospitalisation_id')->references('hospitalisation_id')->on('hospitalisations')->onDelete('cascade');

        });
    }

    public function down()
    {
        Schema::dropIfExists('photos_initiales_brulure');
    }
}
