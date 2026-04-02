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
        Schema::create('module_classe', function (Blueprint $table) {
            $table->string('id_module'); // Clé étrangère vers la table 'module'
            $table->string('nom_classe'); // Clé étrangère vers la table 'classe'

            // Définir id_module et id_classe comme clé primaire composite
            $table->primary(['id_module', 'nom_classe']);

            // Définir id_module comme clé étrangère vers la table 'module'
            $table->foreign('id_module')->references('id_module')->on('module')->onDelete('cascade')->onUpdate('cascade');

            // Définir id_classe comme clé étrangère vers la table 'classe'
            $table->foreign('nom_classe')->references('nom_classe')->on('classe')->onDelete('cascade')->onUpdate('cascade');
        });
    }

    public $timestamps = false;

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('module_classe');
    }
};