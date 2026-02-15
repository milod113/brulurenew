<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTypeServiceTable extends Migration
{
    public function up()
    {
        Schema::create('type_service', function (Blueprint $table) {
            $table->id(); // Creates an auto-incrementing ID column
            $table->string('type_service'); // Column for the type of service
            $table->timestamps(); // Creates created_at and updated_at columns
        });
    }

    public function down()
    {
        Schema::dropIfExists('type_service');
    }
}
