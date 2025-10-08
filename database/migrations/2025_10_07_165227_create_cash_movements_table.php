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
        Schema::create('cash_movements', function (Blueprint $table) {
            $table->id();
            $table->foreignId('cash_opening_id')->constrained()->onDelete('cascade'); // Abertura de caixa
            $table->foreignId('user_id')->constrained()->onDelete('cascade'); // Usuário responsável
            $table->enum('type', ['withdrawal', 'deposit']); // Tipo: sangria ou suprimento
            $table->decimal('amount', 10, 2); // Valor da movimentação
            $table->string('reason'); // Motivo da movimentação
            $table->text('notes')->nullable(); // Observações adicionais
            $table->datetime('movement_at'); // Data/hora da movimentação
            $table->timestamps();
            
            // Índices
            $table->index(['cash_opening_id', 'type']);
            $table->index('user_id');
            $table->index('movement_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('cash_movements');
    }
};
