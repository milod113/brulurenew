<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('acte_types', function (Blueprint $table) {
            $table->id();
            $table->foreignId('acte_category_id')->constrained('acte_categories')->onDelete('cascade');
            $table->string('description');
            $table->string('abbreviation')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('acte_types');
    }
};

