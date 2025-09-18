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
        Schema::create('salle_classes', function (Blueprint $table) {
    $table->id();
    $table->string('nom')->unique();           // Exemple: "B3 DEV A"
    $table->string('code')->unique();          // Exemple: "B3DEV01"
    $table->string('niveau');                  // Exemple: "B3"
    $table->string('specialite');              // Exemple: "DEV"
    $table->boolean('is_active')->default(true);
    $table->timestamps();

    // Une combinaison niveau + spécialité doit être unique
    $table->unique(['niveau', 'specialite']);
});

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('salle_classe');   
    }
};
