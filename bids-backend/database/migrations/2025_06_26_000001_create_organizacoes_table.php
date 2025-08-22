<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('organizacoes', function (Blueprint $table) {
            $table->id();
            $table->string('nome');
            $table->foreignId('id_organizador')->constrained('users')->cascadeOnDelete();
            $table->json('associados_id')->nullable(); // IDs dos usuários associados
            $table->json('colaboradores_id')->nullable();
            $table->string('lugar')->nullable();
            $table->string('foto')->nullable();
            $table->text('descricao')->nullable();
            $table->json('lives')->nullable();       
            $table->json('lances')->nullable();      
            $table->json('favoritos')->nullable();
            $table->string('status')->default('ativo');
            $table->timestamps();
        });
    }

    public function down(): void {
        Schema::dropIfExists('organizacoes');
    }
};