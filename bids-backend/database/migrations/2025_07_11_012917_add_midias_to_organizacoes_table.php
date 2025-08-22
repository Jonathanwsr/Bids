<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddMidiasToOrganizacoesTable extends Migration
{
    public function up()
    {
        Schema::table('organizacoes', function (Blueprint $table) {
            $table->json('midias')->nullable()->after('favoritos');
        });
    }

    public function down()
    {
        Schema::table('organizacoes', function (Blueprint $table) {
            $table->dropColumn('midias');
        });
    }
}
