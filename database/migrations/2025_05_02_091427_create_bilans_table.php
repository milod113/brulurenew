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
        Schema::create('bilans', function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger('hospitalisation_id');
            $table->foreign('hospitalisation_id')
                  ->references('hospitalisation_id')
                  ->on('hospitalisations')
                  ->onDelete('cascade');

            // Référence users.id (doctor)
            $table->foreignId('doctor_id')->constrained('users')->onDelete('cascade');

        // Référence billan.id (billan_list)
           $table->foreignId('bilans_list_id')->constrained('bilans_list')->onDelete('cascade');
            $table->text('reason')->nullable(); // Reason for the request, optional
            $table->timestamps(); // created_at, updated_at timestamps

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bilans');
    }
};
