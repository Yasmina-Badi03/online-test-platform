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
        Schema::create('module_enseignant', function (Blueprint $table) {
            $table->string('id_module'); // Clé étrangère vers la table 'module'
            $table->unsignedBigInteger('id_enseignant'); // Clé étrangère vers la table 'enseignant'

            // Définir id_module et id_enseignant comme clé primaire composite
            $table->primary(['id_module', 'id_enseignant']);

            // Définir id_module comme clé étrangère vers la table 'module'
            $table->foreign('id_module')->references('id_module')->on('module')->onDelete('cascade')->onUpdate('cascade');

            // Définir id_enseignant comme clé étrangère vers la table 'enseignant'
            $table->foreign('id_enseignant')->references('id')->on('enseignants')->onDelete('cascade')->onUpdate('cascade');
        });
    }

    public $timestamps = false;

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('module_enseignant');
    }
};