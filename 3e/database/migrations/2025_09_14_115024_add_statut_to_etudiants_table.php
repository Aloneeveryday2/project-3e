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
        Schema::table('etudiants', function (Blueprint $table) {
            $table->enum('statut', ['normal', 'attention', 'en_danger', 'exclu'])
                  ->default('normal')
                  ->after('classe_id')
                  ->comment('Statut de l\'étudiant basé sur son taux d\'absence');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('etudiants', function (Blueprint $table) {
            $table->dropColumn('statut');
        });
    }
};
