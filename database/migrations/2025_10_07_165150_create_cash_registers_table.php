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
        Schema::create('cash_registers', function (Blueprint $table) {
            $table->id();
            $table->string('name'); // Nome do caixa (Caixa 1, Caixa 2, etc.)
            $table->string('location')->nullable(); // Localização do caixa
            $table->text('description')->nullable(); // Descrição do caixa
            $table->boolean('active')->default(true); // Status ativo/inativo
            $table->timestamps();
            
            // Índices
            $table->index('active');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('cash_registers');
    }
};
