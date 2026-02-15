<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateHospitalisationsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('hospitalisations', function (Blueprint $table) {
            $table->id('hospitalisation_id'); // Auto-incrementing primary key
            $table->unsignedBigInteger('patient_id'); // Foreign key
            $table->dateTime('date_admission');
            $table->dateTime('date_sortie')->nullable(); // Can be NULL
            $table->string('motif_hospitalisation');
            $table->string('service_hospitalisation');
            $table->string('chambre')->nullable(); // Room number can be NULL
            $table->string('lit')->nullable(); // Bed number can be NULL
            $table->string('medecin_traitant')->nullable(); // Attending physician can be NULL
            $table->text('notes')->nullable(); // Additional notes can be NULL
            $table->timestamps();

            // Foreign key constraint
            $table->foreign('patient_id')->references('patient_id')->on('patients')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('hospitalisations');
    }
}
