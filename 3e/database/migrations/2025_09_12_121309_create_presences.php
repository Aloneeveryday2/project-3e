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
        Schema::create('presences', function (Blueprint $table) {
            $table->id('presence_id');
            $table->unsignedBigInteger('seance_id');
            $table->unsignedBigInteger('etudiant_id');
            $table->enum('statut', ['present', 'retard', 'absent']);
            $table->boolean('justifie')->default(false);
            $table->text('motif')->nullable();
            $table->time('heure_arrivee')->nullable(); // Pour les retards
            $table->text('remarques')->nullable(); // Remarques du professeur
            $table->timestamps();
            
            // Index pour optimiser les requêtes
            $table->index(['seance_id', 'etudiant_id']);
            $table->index('statut');
            $table->index('justifie');
            
            // Contraintes de clés étrangères
            $table->foreign('seance_id')->references('seance_id')->on('seances')->onDelete('cascade');
            $table->foreign('etudiant_id')->references('etudiant_id')->on('etudiants')->onDelete('cascade');
            
            // Contrainte d'unicité pour éviter les doublons
            $table->unique(['seance_id', 'etudiant_id']);
        });

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('presences');
    }
};
