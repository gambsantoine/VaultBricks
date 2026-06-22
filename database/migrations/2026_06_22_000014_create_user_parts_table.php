<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('user_parts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('part_num');
            $table->integer('color_id');
            $table->unsignedInteger('quantity')->default(1);
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->unique(['user_id', 'part_num', 'color_id']);
            $table->foreign('part_num')->references('part_num')->on('lego_parts');
            $table->foreign('color_id')->references('id')->on('lego_colors');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('user_parts');
    }
};
