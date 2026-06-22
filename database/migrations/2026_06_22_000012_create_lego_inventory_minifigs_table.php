<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('lego_inventory_minifigs', function (Blueprint $table) {
            $table->integer('inventory_id');
            $table->string('fig_num');
            $table->integer('quantity');

            $table->primary(['inventory_id', 'fig_num']);

            $table->foreign('inventory_id')->references('id')->on('lego_inventories')->cascadeOnDelete();
            $table->foreign('fig_num')->references('fig_num')->on('lego_minifigs');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('lego_inventory_minifigs');
    }
};
