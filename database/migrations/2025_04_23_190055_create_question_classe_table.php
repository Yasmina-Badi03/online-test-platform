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
        Schema::create('question_classe', function (Blueprint $table) {
            $table->string('id_question'); // Clé étrangère vers la table 'question'
            $table->string('nom_classe'); // Clé étrangère vers la table 'classe'

            // Définir id_question et nom_classe comme clé primaire composite
            $table->primary(['id_question', 'nom_classe']);

            // Définir id_question comme clé étrangère vers la table 'question'
            $table->foreign('id_question')->references('id_question')->on('question')->onDelete('cascade')->onUpdate('cascade');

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
        Schema::dropIfExists('question_classe');
    }
};