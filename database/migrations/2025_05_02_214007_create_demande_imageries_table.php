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
        Schema::create('demande_imageries', function (Blueprint $table) {
            $table->id();

            // Reference to hospitalisation_id in hospitalisations table
            $table->unsignedBigInteger('hospitalisation_id');
            $table->foreign('hospitalisation_id')
                  ->references('hospitalisation_id')
                  ->on('hospitalisations')
                  ->onDelete('cascade');

            // Reference to users.id (doctor)
            $table->foreignId('doctor_id')->constrained('users')->onDelete('cascade');

            // Reference to imageries.id (imagerie table)
            $table->foreignId('imagerie_id')->constrained('imageries')->onDelete('cascade');

            // Optional reason for the request
            $table->text('reason')->nullable();

            $table->timestamps(); // created_at, updated_at timestamps
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('demande_imageries');
    }
};
