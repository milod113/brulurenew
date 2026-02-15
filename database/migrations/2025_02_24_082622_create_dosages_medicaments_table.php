<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('dosages_medicaments', function (Blueprint $table) {
            $table->id();
            $table->string('dosage'); // Ex: "500 mg", "10 ml"
            $table->string('unite'); // Ex: "mg", "ml", "gouttes"
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('dosages_medicaments');
    }
};
