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
        Schema::create('question_test', function (Blueprint $table) {
            $table->string('id_question'); // Clé étrangère vers la table 'question'
            $table->unsignedBigInteger('id_test'); // Clé étrangère vers la table 'test'

            // Définir id_question et id_test comme clé primaire composite
            $table->primary(['id_question', 'id_test']);

            // Définir id_question comme clé étrangère vers la table 'question'
            $table->foreign('id_question')->references('id_question')->on('question')->onDelete('cascade')->onUpdate('cascade');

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
        Schema::dropIfExists('question_test');
    }
};