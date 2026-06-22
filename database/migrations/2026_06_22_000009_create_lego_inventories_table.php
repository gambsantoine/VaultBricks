<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('lego_inventories', function (Blueprint $table) {
            $table->integer('id')->primary();
            $table->integer('version')->default(1);
            // set_num can reference either lego_sets.set_num or lego_minifigs.fig_num
            $table->string('set_num');

            $table->index('set_num');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('lego_inventories');
    }
};
