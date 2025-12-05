<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddBoFieldsToDemandesTable extends Migration
{
    public function up()
    {
        Schema::table('demandes', function (Blueprint $table) {
            $table->string('numero_bo')->nullable()->after('type');
            $table->date('date_sortie_bo')->nullable()->after('numero_bo');
        });
    }

    public function down()
    {
        Schema::table('demandes', function (Blueprint $table) {
            $table->dropColumn(['numero_bo', 'date_sortie_bo']);
        });
    }
} 