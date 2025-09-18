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
        Schema::create('notifications', function (Blueprint $table) {
            $table->id('notification_id');
            $table->unsignedBigInteger('type_id');
            $table->string('titre');
            $table->text('contenu');
            $table->unsignedBigInteger('seance_id')->nullable();
            $table->unsignedBigInteger('presence_id')->nullable();
            $table->timestamp('created_at');
            $table->timestamp('updated_at')->nullable();
            
            $table->foreign('type_id')->references('type_id')->on('type_notifications')->onDelete('cascade');
            $table->foreign('seance_id')->references('seance_id')->on('seances')->onDelete('cascade');
            $table->foreign('presence_id')->references('presence_id')->on('presences')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('notifications');
    }
};
