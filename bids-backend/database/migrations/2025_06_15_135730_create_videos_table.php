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
    Schema::create('videos', function (Blueprint $table) {
        $table->id();
        $table->string('titulo')->nullable(); // Ex: "Gol do segundo tempo"
        $table->string('arquivo'); // caminho do arquivo
        $table->foreignId('user_id')->constrained()->onDelete('cascade');
        $table->foreignId('camera_id')->constrained()->onDelete('cascade');
        $table->timestamp('gravado_em')->nullable(); // Data/hora do lance
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('videos');
    }
};
