<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddServiceIdToHospitalisationsTable extends Migration
{
    public function up()
    {
        Schema::table('hospitalisations', function (Blueprint $table) {
            // Assuming 'service_id' is the foreign key you want to add
            $table->unsignedBigInteger('service_id')->nullable(); // Add the service_id column

            // Add foreign key constraint
            $table->foreign('service_id')->references('id')->on('services')->onDelete('cascade');
        });
    }

    public function down()
    {
        Schema::table('hospitalisations', function (Blueprint $table) {
            // Drop the foreign key constraint first
            $table->dropForeign(['service_id']);
            // Then drop the column
            $table->dropColumn('service_id');
        });
    }
}
