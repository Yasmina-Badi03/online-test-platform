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
        Schema::create('historique', function (Blueprint $table) {
            $table->unsignedBigInteger('id_etudiant'); // Clé étrangère vers la table 'etudiant'
            $table->unsignedBigInteger('id_test'); // Clé étrangère vers la table 'test'
            $table->boolean('validation'); // Indique si le test est validé
            $table->float('score'); // Score obtenu par l'étudiant
            $table->dateTime('date_test'); // Date du test

            // Définir id_etudiant et id_test comme clé primaire composite
            $table->primary(['id_etudiant', 'id_test']);

            // Définir id_etudiant comme clé étrangère vers la table 'etudiant'
            $table->foreign('id_etudiant')->references('id')->on('etudiant')->onDelete('cascade')->onUpdate('cascade');

            // Définir id_test comme clé étrangère vers la table 'test'
            $table->foreign('id_test')->references('id')->on('test')->onDelete('cascade')->onUpdate('cascade');
        });
    }

    public $timestamps = false;

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('historique');
    }
};