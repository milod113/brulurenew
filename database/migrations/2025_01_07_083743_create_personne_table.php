<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePersonneTable extends Migration
{
    public function up()
    {
        Schema::create('personne', function (Blueprint $table) {
            $table->id(); // Creates an auto-incrementing ID
            $table->string('nom'); // First name
            $table->string('prenom'); // Last name
            $table->date('date_naissance'); // Date of birth
            $table->string('adresse'); // Address
            $table->unsignedBigInteger('id_service'); // Foreign key for service
            $table->unsignedBigInteger('grade_id'); // Keep this as unsignedInteger (defaults to INT(11))
            $table->string('matricule')->unique(); // Matricule, unique identifier
            $table->timestamps(); // Created at and updated at timestamps

            // Foreign key constraints
            $table->foreign('id_service')->references('id')->on('services')->onDelete('cascade');
            $table->foreign('grade_id')->references('id_grade')->on('grades')->onDelete('cascade');
        });
    }

    public function down()
    {
        Schema::dropIfExists('personne');
    }
}
