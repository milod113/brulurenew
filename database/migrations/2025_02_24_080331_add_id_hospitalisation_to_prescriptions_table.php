<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddIdHospitalisationToPrescriptionsTable extends Migration
{
    public function up()
    {
        Schema::table('prescriptions', function (Blueprint $table) {
            // Add the foreign key column
            $table->unsignedBigInteger('id_hospitalisation')->nullable(); // Adjust nullable as needed

            // Define the foreign key constraint
            $table->foreign('id_hospitalisation')->references('hospitalisation_id')->on('hospitalisations')->onDelete('cascade');
        });
    }

    public function down()
    {
        Schema::table('prescriptions', function (Blueprint $table) {
            $table->dropForeign(['id_hospitalisation']); // Drop the foreign key
            $table->dropColumn('id_hospitalisation'); // Drop the column
        });
    }
}
