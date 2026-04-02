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
        Schema::create('test', function (Blueprint $table) {
            $table->id(); // Clé primaire auto-incrémentée
            $table->string('nom_test'); // Nom du test
            $table->enum('niveau', ['facile', 'moyen', 'difficile']); // Niveau du test
            $table->dateTime('date_lancement'); // Date de lancement
            $table->dateTime('date_expiration'); // Date d'expiration
            $table->string('id_module'); // Clé étrangère vers la table 'module'
            $table->string('nom_groupe'); // Clé étrangère vers la table 'groupe'

            // Définir id_module comme clé étrangère vers la table 'module'
            $table->foreign('id_module')->references('id_module')->on('module')->onDelete('cascade')->onUpdate('cascade');

            // Définir nom_groupe comme clé étrangère vers la table 'groupe'
            $table->foreign('nom_groupe')->references('nom_groupe')->on('groupe')->onDelete('cascade')->onUpdate('cascade');
        });
    }

    public $timestamps = false;

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('test');
    }
};