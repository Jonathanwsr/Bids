<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('streams', function (Blueprint $table) {
            $table->boolean('privada')->default(false)->after('em_destaque');
            $table->string('senha')->nullable()->after('privada');
            $table->integer('maximo_participantes')->nullable()->after('senha');
            $table->boolean('gravacao_ativa')->default(false)->after('maximo_participantes');
            $table->string('slug')->nullable()->after('nome_sala');
        });
    }

    public function down(): void
    {
        Schema::table('streams', function (Blueprint $table) {
            $table->dropColumn([
                'privada',
                'senha',
                'maximo_participantes',
                'gravacao_ativa',
                'slug',
            ]);
        });
    }
};
