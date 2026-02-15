<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('prescribed_actes', function (Blueprint $table) {
            $table->id();

            // Référence hospitalisations.hospitalisation_id
            $table->unsignedBigInteger('hospitalisation_id');
            $table->foreign('hospitalisation_id')
                  ->references('hospitalisation_id')
                  ->on('hospitalisations')
                  ->onDelete('cascade');

            // Référence users.id (doctor)
            $table->foreignId('doctor_id')->constrained('users')->onDelete('cascade');

            // Référence acte_types.id
            $table->foreignId('acte_type_id')->constrained('acte_types')->onDelete('cascade');

            $table->time('start_time');
            $table->time('end_time');
            $table->integer('times_per_day'); // nombre de fois par jour
            $table->time('time_between_acte'); // nombre de fois par jour

            $table->text('notes')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('prescribed_actes');
    }
};
