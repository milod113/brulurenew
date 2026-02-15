<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateCommunesTable extends Migration
{
    public function up()
    {
        Schema::create('communes', function (Blueprint $table) {
            $table->id(); // Equivalent to bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT
            $table->string('name'); // varchar(255) NOT NULL
            $table->string('arabic_name'); // varchar(255) NOT NULL
            $table->string('post_code'); // varchar(255) NOT NULL
            $table->unsignedBigInteger('wilaya_id'); // bigint(20) UNSIGNED NOT NULL
            $table->double('longitude'); // double NOT NULL
            $table->double('latitude'); // double NOT NULL
            $table->timestamps(); // created_at and updated_at

            // Foreign key constraint
            $table->foreign('wilaya_id')
                  ->references('id')
                  ->on('wilayas')
                  ->onDelete('cascade'); // Optional: adjust on delete behavior
        });
    }

    public function down()
    {
        Schema::dropIfExists('communes');
    }
}
