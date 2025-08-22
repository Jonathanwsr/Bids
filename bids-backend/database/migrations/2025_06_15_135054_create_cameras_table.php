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
    Schema::create('cameras', function (Blueprint $table) {
        $table->id();
        $table->string('nome');
        $table->string('ip_stream'); // ex: rtsp://192.168.1.100/live
        $table->string('localizacao')->nullable(); // Ex: Campo A
        $table->foreignId('user_id')->constrained()->onDelete('cascade'); // Dono da câmera
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('cameras');
    }
};
