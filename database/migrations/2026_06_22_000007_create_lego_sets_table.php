<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('lego_sets', function (Blueprint $table) {
            $table->string('set_num')->primary();
            $table->string('name');
            $table->smallInteger('year')->nullable();
            $table->integer('theme_id');
            $table->integer('num_parts')->default(0);
            $table->string('img_url')->nullable();

            $table->foreign('theme_id')->references('id')->on('lego_themes');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('lego_sets');
    }
};
