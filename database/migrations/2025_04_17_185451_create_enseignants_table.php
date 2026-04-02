<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('enseignants', function (Blueprint $table) {
            $table->engine = 'InnoDB';
 
            $table->unsignedBigInteger('id'); // Clé primaire et étrangère
            $table->string('departement');
            $table->primary('id');
            // Définir l'ID comme clé étrangère vers la table 'users'
            $table->foreign('id')->references('id')->on('users')->onDelete('cascade')->onUpdate('cascade');
        });
    }
    public $timestamps = false; 

    public function down(): void
    {
        Schema::dropIfExists('enseignants');
    }


};
