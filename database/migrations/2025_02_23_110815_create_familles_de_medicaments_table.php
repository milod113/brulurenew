<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateFamillesDeMedicamentsTable extends Migration
{
    public function up()
    {
        Schema::create('familles_de_medicaments', function (Blueprint $table) {
            $table->id(); // Auto-incrementing ID
            $table->string('nom'); // Name of the family
            $table->text('description')->nullable(); // Description of the family
            $table->timestamps(); // Created at and updated at timestamps
        });
    }

    public function down()
    {
        Schema::dropIfExists('familles_de_medicaments');
    }
}
