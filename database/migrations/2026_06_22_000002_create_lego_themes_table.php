<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('lego_themes', function (Blueprint $table) {
            $table->integer('id')->primary();
            $table->string('name');
            $table->integer('parent_id')->nullable();

            $table->foreign('parent_id')->references('id')->on('lego_themes')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('lego_themes');
    }
};
