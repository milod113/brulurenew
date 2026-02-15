<?php

// database/migrations/xxxx_xx_xx_xxxxxx_create_bilans_list_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateBilansListTable extends Migration
{
    public function up()
    {
        Schema::create('bilans_list', function (Blueprint $table) {
            $table->id(); // Auto-incrementing ID
            $table->string('bilan_name'); // Column for the name of the bilan
            $table->timestamps(); // created_at and updated_at timestamps
        });
    }

    public function down()
    {
        Schema::dropIfExists('bilans_list');
    }
}
