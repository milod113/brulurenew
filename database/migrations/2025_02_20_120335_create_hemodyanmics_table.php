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
        Schema::create('hemodyanmics', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('hospitalisation_id'); // Foreign key
            $table->decimal('heart_rate', 5, 2); // Fréquence cardiaque (bpm)
            $table->decimal('blood_pressure_systolic', 5, 2); // Pression artérielle systolique (mmHg)
            $table->decimal('blood_pressure_diastolic', 5, 2); // Pression artérielle diastolique (mmHg)
            $table->decimal('hematocrit', 5, 2)->nullable(); // Hématocrite (%)
            $table->decimal('hemoglobin', 5, 2)->nullable(); // Hémoglobine (g/dL)
            $table->decimal('lactate', 5, 2)->nullable(); // Lactates (mmol/L)
            $table->decimal('urine_output', 5, 2)->nullable(); // Diurèse (mL/kg/h)
            $table->decimal('fluid_intake', 8, 2)->nullable(); // Volume de perfusion (mL)
            $table->decimal('pvc', 5, 2)->nullable(); // Pression veineuse centrale (mmHg)
            $table->decimal('temperature', 5, 2)->nullable(); // Température corporelle (°C)
            $table->text('notes')->nullable(); // Remarques et observations
            $table->foreign('hospitalisation_id')->references('hospitalisation_id')->on('hospitalisations')->onDelete('cascade');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('hemodyanmics');
    }
};
