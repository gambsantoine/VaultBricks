<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('lego_elements', function (Blueprint $table) {
            $table->string('element_id')->primary();
            $table->string('part_num');
            $table->integer('color_id');
            $table->string('design_id')->nullable();

            $table->foreign('part_num')->references('part_num')->on('lego_parts');
            $table->foreign('color_id')->references('id')->on('lego_colors');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('lego_elements');
    }
};
