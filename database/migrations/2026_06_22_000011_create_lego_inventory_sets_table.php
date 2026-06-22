<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('lego_inventory_sets', function (Blueprint $table) {
            $table->integer('inventory_id');
            $table->string('set_num');
            $table->integer('quantity');

            $table->primary(['inventory_id', 'set_num']);

            $table->foreign('inventory_id')->references('id')->on('lego_inventories')->cascadeOnDelete();
            $table->foreign('set_num')->references('set_num')->on('lego_sets');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('lego_inventory_sets');
    }
};
