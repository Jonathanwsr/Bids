<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::table('users', function (Blueprint $table) {
            $table->string('role')->default('associado','colaborador','organizador');
            $table->string('id_assas')->nullable();

            $table->string('foto')->nullable();
            $table->string('status')->default('ativo');
            $table->foreignId('organizacao_id')->nullable()->constrained('organizacoes')->nullOnDelete();
            $table->string('tipo')->nullable();
        });
    }

    public function down(): void {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['role', 'id_assas', 'foto', 'status', 'tipo']);
            $table->dropForeign(['organizacao_id']);
            $table->dropColumn('organizacao_id');
        });
    }
};