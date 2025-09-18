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
        // Supprimer la table parent_etudiant existante avec les mauvaises contraintes
        Schema::dropIfExists('parent_etudiant');
        
        // Recréer la table avec les bonnes contraintes
        Schema::create('parent_etudiant', function (Blueprint $table) {
            $table->unsignedBigInteger('parent_id');
            $table->unsignedBigInteger('etudiant_id');
            $table->timestamps();
            
            $table->foreign('parent_id')->references('parent_id')->on('parents')->onDelete('cascade');
            $table->foreign('etudiant_id')->references('etudiant_id')->on('etudiants')->onDelete('cascade');
            
            // Clé primaire composite pour éviter les doublons
            $table->primary(['parent_id', 'etudiant_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Supprimer la table corrigée
        Schema::dropIfExists('parent_etudiant');
        
        // Recréer l'ancienne table (avec les mauvaises contraintes)
        Schema::create('parent_etudiant', function (Blueprint $table) {
            $table->foreignId('parent_id')->constrained('parents')->onDelete('cascade');
            $table->foreignId('etudiant_id')->constrained('etudiants')->onDelete('cascade');
            $table->timestamps();
            
            $table->primary(['parent_id', 'etudiant_id']);
        });
    }
};
