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
        Schema::create('reponse', function (Blueprint $table) {
            $table->id('id_reponse'); // Clé primaire
            $table->unsignedBigInteger('id_etudiant'); // Clé étrangère vers la table 'etudiant'
            $table->string('id_question'); // Clé étrangère vers la table 'question'
            $table->text('reponse_donnee'); // Réponse donnée par l'étudiant
            $table->boolean('correcte'); // Indique si la réponse est correcte
            $table->integer('duree_reponse'); // Durée prise pour répondre (en secondes)

            // Définir id_etudiant comme clé étrangère vers la table 'etudiant'
            $table->foreign('id_etudiant')->references('id')->on('etudiant')->onDelete('cascade')->onUpdate('cascade');

            // Définir id_question comme clé étrangère vers la table 'question'
            $table->foreign('id_question')->references('id_question')->on('question')->onDelete('cascade')->onUpdate('cascade');
        });
    }

    public $timestamps = false;

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('reponse');
    }
};