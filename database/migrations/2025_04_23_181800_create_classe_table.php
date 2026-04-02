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
        Schema::create('classe', function (Blueprint $table) {
            $table->string('nom_classe')->primary(); // Clé primaire
            $table->string('nom_filiere'); // Clé étrangère vers 'filiere'

            // Définir nom_filiere comme clé étrangère vers la table 'filiere'
            $table->foreign('nom_filiere')->references('nom_filiere')->on('filiere')->onDelete('cascade')->onUpdate('cascade');
        });
    }

    public $timestamps = false;

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('classe');
    }
};