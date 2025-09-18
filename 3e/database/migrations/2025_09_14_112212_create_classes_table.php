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
        Schema::create('classes', function (Blueprint $table) {
            $table->id('classe_id');
            $table->string('nom');
            $table->string('annee');
            $table->unsignedBigInteger('coordinateur_id');
            $table->timestamps();
            
            $table->foreign('coordinateur_id')->references('coordinateur_id')->on('coordinateurs')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('classes');
    }
};
