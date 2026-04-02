<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('reponse', function (Blueprint $table) {
            $table->unsignedBigInteger('id_test')->after('id_question');
            $table->foreign('id_test')->references('id')->on('test')->onDelete('cascade');
        });
    }

    public function down()
    {
        Schema::table('reponse', function (Blueprint $table) {
            $table->dropForeign(['id_test']);
            $table->dropColumn('id_test');
        });
    }
};