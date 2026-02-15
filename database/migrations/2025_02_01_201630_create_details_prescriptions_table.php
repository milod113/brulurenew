<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::create('details_prescriptions', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('id_prescription');
            $table->unsignedBigInteger('id_medicament');
            $table->integer('amount');
            $table->string('dosage');
            $table->timestamps();

            $table->foreign('id_prescription')->references('id')->on('prescriptions')->onDelete('cascade');
            $table->foreign('id_medicament')->references('id')->on('medicaments')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('details_prescriptions');
    }
};
