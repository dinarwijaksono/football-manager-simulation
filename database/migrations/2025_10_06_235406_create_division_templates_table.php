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
        Schema::create('division_templates', function (Blueprint $table) {
            $table->id();
            $table->string('country_id', 10);
            $table->string('country', 100);
            $table->string('name', 100);
            $table->integer('level');
            $table->integer('number_of_club');
            $table->integer('number_of_promotion');
            $table->integer('number_of_degradation');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('division_templates');
    }
};
