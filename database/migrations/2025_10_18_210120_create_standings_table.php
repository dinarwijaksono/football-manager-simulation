<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('standings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('profile_id')->constrained('profiles')->onDelete('cascade');
            $table->integer('division_id');
            $table->integer('club_id');
            $table->integer('season');
            $table->integer('ranking');
            $table->integer('played');
            $table->integer('win');
            $table->integer('draw');
            $table->integer('lost');
            $table->integer('gol_in');
            $table->integer('gol_out');
            $table->integer('gol_difference');
            $table->integer('point');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('standings');
    }
};
