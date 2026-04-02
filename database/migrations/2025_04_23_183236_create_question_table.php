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
        Schema::create('question', function (Blueprint $table) {
            $table->id('id_question'); // Clé primaire
            $table->text('ennonce'); // Énoncé de la question
            $table->string('reponse_correcte'); // Réponse correcte
            $table->string('choix1'); // Premier choix
            $table->string('choix2'); // Deuxième choix
            $table->string('choix3'); // Troisième choix
            $table->float('note'); // Note attribuée à la question
            $table->enum('niveau', ['facile', 'moyen', 'difficile']); // Niveau de difficulté
            $table->integer('duree_max'); // Durée maximale pour répondre
            $table->string('id_module'); // Clé étrangère vers la table 'module'

            // Définir id_module comme clé étrangère vers la table 'module'
            $table->foreign('id_module')->references('id_module')->on('module')->onDelete('cascade')->onUpdate('cascade');
        });
    }

    public $timestamps = false;

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('question');
    }
};