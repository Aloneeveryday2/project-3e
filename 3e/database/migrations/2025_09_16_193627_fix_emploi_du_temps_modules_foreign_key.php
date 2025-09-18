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
            // Supprimer l'ancienne contrainte de clé étrangère pour modules
            $table->dropForeign(['module_id']);
            
            // Recréer la contrainte avec la bonne référence
            $table->foreign('module_id')->references('module_id')->on('modules')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('emploi_du_temps', function (Blueprint $table) {
            // Supprimer la nouvelle contrainte
            $table->dropForeign(['module_id']);
            
            // Recréer l'ancienne contrainte (incorrecte)
            $table->foreign('module_id')->references('id')->on('modules')->onDelete('cascade');
        });
    }
};
