<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateLitsTable extends Migration
{
    public function up()
    {
        Schema::create('lits', function (Blueprint $table) {
            $table->id();
            $table->foreignId('salle_id')->constrained()->onDelete('cascade'); // Foreign key to salle
            $table->string('numero'); // Bed number
            $table->boolean('disponible')->default(true); // Availability status
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('lits');
    }
}
