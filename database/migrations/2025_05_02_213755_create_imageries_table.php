<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateImageriesTable extends Migration
{
    public function up()
    {
        Schema::create('imageries', function (Blueprint $table) {
            $table->id();
            $table->string('imagerie_name'); // Renommé de 'bilan_name' à 'imagerie_name'
            $table->string('imagerie_code')->unique(); // Renommé de 'bilan_code' à 'imagerie_code'
            $table->text('description')->nullable();
            $table->string('type')->nullable(); // ex: 'scanner', 'IRM', etc.
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('imageries');
    }
}

