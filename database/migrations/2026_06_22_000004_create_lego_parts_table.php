<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('lego_parts', function (Blueprint $table) {
            $table->string('part_num')->primary();
            $table->string('name');
            $table->integer('part_cat_id');
            $table->string('part_material')->nullable();

            $table->foreign('part_cat_id')->references('id')->on('lego_part_categories');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('lego_parts');
    }
};
