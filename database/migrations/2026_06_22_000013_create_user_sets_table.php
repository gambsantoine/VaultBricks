<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('user_sets', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('set_num');
            $table->unsignedSmallInteger('quantity')->default(1);
            $table->text('notes')->nullable();
            $table->date('acquired_at')->nullable();
            $table->timestamps();

            $table->unique(['user_id', 'set_num']);
            $table->foreign('set_num')->references('set_num')->on('lego_sets');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('user_sets');
    }
};
