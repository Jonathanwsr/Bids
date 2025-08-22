<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
{
    Schema::table('streams', function (Blueprint $table) {
        $table->foreignId('organizacao_id')->nullable()->constrained('organizacoes')->onDelete('set null');
        $table->boolean('aprovada')->default(false);
        $table->boolean('em_destaque')->default(false); 
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        //
    }
};
