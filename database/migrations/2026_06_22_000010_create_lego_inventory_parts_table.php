<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('lego_inventory_parts', function (Blueprint $table) {
            $table->integer('inventory_id');
            $table->string('part_num');
            $table->integer('color_id');
            $table->integer('quantity');
            $table->boolean('is_spare')->default(false);
            $table->string('img_url')->nullable();

            $table->primary(['inventory_id', 'part_num', 'color_id', 'is_spare']);

            $table->foreign('inventory_id')->references('id')->on('lego_inventories')->cascadeOnDelete();
            $table->foreign('part_num')->references('part_num')->on('lego_parts');
            $table->foreign('color_id')->references('id')->on('lego_colors');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('lego_inventory_parts');
    }
};
