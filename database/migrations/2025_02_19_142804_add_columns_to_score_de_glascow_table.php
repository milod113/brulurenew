<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddColumnsToScoreDeGlascowTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('score_de_glascow', function (Blueprint $table) {
            $table->string('ouverture_des_yeuxs')->nullable();
            $table->string('reponse_verbales')->nullable();
            $table->string('reponse_motrices')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('score_de_glascow', function (Blueprint $table) {
            $table->dropColumn(['ouverture_des_yeuxs', 'reponse_verbales', 'reponse_motrices']);
        });
    }
}
