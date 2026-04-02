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
        Schema::create('etudiant', function (Blueprint $table) {
            $table->unsignedBigInteger('id'); // Clé primaire et étrangère vers 'users'
            $table->string('nom_groupe'); // Clé étrangère vers 'groupe'

            // Définir l'ID comme clé primaire
            $table->primary('id');

            // Définir l'ID comme clé étrangère vers la table 'users'
            $table->foreign('id')->references('id')->on('users')->onDelete('cascade')->onUpdate('cascade');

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
        Schema::dropIfExists('etudiant');
    }
};