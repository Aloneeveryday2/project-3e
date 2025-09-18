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
        Schema::table('emploi_du_temps', function (Blueprint $table) {
            // Supprimer l'ancienne contrainte de clé étrangère
            $table->dropForeign(['modifie_par']);
            
            // Recréer la contrainte avec la bonne référence
            $table->foreign('modifie_par')->references('coordinateur_id')->on('coordinateurs')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('emploi_du_temps', function (Blueprint $table) {
            // Supprimer la nouvelle contrainte
            $table->dropForeign(['modifie_par']);
            
            // Recréer l'ancienne contrainte (incorrecte)
            $table->foreign('modifie_par')->references('id')->on('coordinateurs')->onDelete('set null');
        });
    }
};
