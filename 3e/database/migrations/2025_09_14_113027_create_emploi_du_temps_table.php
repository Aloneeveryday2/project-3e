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
        Schema::create('emploi_du_temps', function (Blueprint $table) {
            $table->id('edt_id');
            $table->foreignId('classe_id')->constrained('classes', 'classe_id')->onDelete('cascade');
            $table->foreignId('module_id')->constrained('modules')->onDelete('cascade');
            $table->foreignId('professeur_id')->constrained('professeurs')->onDelete('cascade');
            $table->string('jour'); // Lundi, Mardi, etc.
            $table->time('heure_debut');
            $table->time('heure_fin');
            $table->string('salle')->nullable();
            $table->enum('statut', ['programme', 'annule', 'reporte', 'termine'])->default('programme');
            $table->text('motif_modification')->nullable(); // Raison de l'annulation/report
            $table->date('date_cours'); // Date spécifique du cours
            $table->date('nouvelle_date')->nullable(); // Nouvelle date en cas de report
            $table->time('nouvelle_heure_debut')->nullable();
            $table->time('nouvelle_heure_fin')->nullable();
            $table->string('nouvelle_salle')->nullable();
            $table->foreignId('modifie_par')->nullable()->constrained('coordinateurs', 'coordinateur_id')->onDelete('set null');
            $table->timestamp('date_modification')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('emploi_du_temps');
    }
};
