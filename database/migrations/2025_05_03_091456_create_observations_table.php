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
        Schema::create('observations', function (Blueprint $table) {
            $table->id();

            // Reference to hospitalisation_id in hospitalisations table
            $table->unsignedBigInteger('hospitalisation_id');
            $table->foreign('hospitalisation_id')
                  ->references('hospitalisation_id')
                  ->on('hospitalisations')
                  ->onDelete('cascade');

            // Reference to users.id (doctor or user)
            $table->unsignedBigInteger('user_id');
            $table->foreign('user_id')
                  ->references('id')
                  ->on('users')
                  ->onDelete('cascade');

            // Attributes for the observation
            $table->string('titre_observation'); // Title of the observation
            $table->text('observation'); // The actual observation text
            $table->dateTime('datetime'); // Date and time of the observation

            $table->timestamps(); // created_at, updated_at timestamps
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('observations');
    }
};
