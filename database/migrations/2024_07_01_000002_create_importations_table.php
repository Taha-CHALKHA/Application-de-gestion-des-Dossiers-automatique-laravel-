<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateImportationsTable extends Migration
{
    public function up()
    {
        Schema::create('importations', function (Blueprint $table) {
            $table->increments('id');
            $table->string('colonne1')->nullable();
            $table->string('colonne2')->nullable();
            $table->string('colonne3')->nullable();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('importations');
    }
} 