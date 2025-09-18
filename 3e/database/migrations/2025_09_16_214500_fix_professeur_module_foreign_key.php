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
        Schema::table('professeur_module', function (Blueprint $table) {
            // Supprimer l'ancienne contrainte incorrecte
            $table->dropForeign(['professeur_id']);
            
            // Recréer la contrainte avec la bonne référence
            $table->foreign('professeur_id')->references('id')->on('professeurs')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('professeur_module', function (Blueprint $table) {
            // Supprimer la contrainte corrigée
            $table->dropForeign(['professeur_id']);
            
            // Restaurer l'ancienne contrainte incorrecte
            $table->foreign('professeur_id')->references('professeur_id')->on('professeurs')->onDelete('cascade');
        });
    }
};