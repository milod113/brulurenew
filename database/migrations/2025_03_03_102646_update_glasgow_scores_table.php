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

        Schema::table('score_de_glascow', function (Blueprint $table) {

            $table->boolean('copererant'); // Nouveau champ : concious (conscient)
            $table->boolean('concious'); // Nouveau champ : concious (conscient)

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        //
    }
};
