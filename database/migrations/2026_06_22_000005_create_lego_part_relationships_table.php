<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('lego_part_relationships', function (Blueprint $table) {
            $table->string('rel_type', 1);
            $table->string('child_part_num');
            $table->string('parent_part_num');

            $table->primary(['rel_type', 'child_part_num', 'parent_part_num']);

            $table->foreign('child_part_num')->references('part_num')->on('lego_parts');
            $table->foreign('parent_part_num')->references('part_num')->on('lego_parts');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('lego_part_relationships');
    }
};
