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
        Schema::create('groupe', function (Blueprint $table) {
            $table->string('nom_groupe')->primary(); // Clé primaire
            $table->string('nom_classe'); // Clé étrangère vers 'classe'

            // Définir nom_classe comme clé étrangère vers la table 'classe'
            $table->foreign('nom_classe')->references('nom_classe')->on('classe')->onDelete('cascade')->onUpdate('cascade');
        });
    }

    public $timestamps = false;

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('groupe');
    }
};