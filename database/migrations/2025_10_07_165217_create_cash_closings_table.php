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
        Schema::create('cash_closings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('cash_opening_id')->constrained()->onDelete('cascade'); // Abertura relacionada
            $table->foreignId('user_id')->constrained()->onDelete('cascade'); // Usuário responsável pelo fechamento
            $table->decimal('expected_amount', 10, 2); // Valor esperado (calculado)
            $table->decimal('actual_amount', 10, 2); // Valor real contado
            $table->decimal('difference', 10, 2); // Diferença (sobra/falta)
            $table->decimal('total_sales', 10, 2)->default(0); // Total de vendas
            $table->decimal('total_withdrawals', 10, 2)->default(0); // Total de sangrias
            $table->decimal('total_deposits', 10, 2)->default(0); // Total de suprimentos
            $table->datetime('closed_at'); // Data/hora do fechamento
            $table->text('notes')->nullable(); // Observações do fechamento
            $table->timestamps();
            
            // Índices
            $table->index('cash_opening_id');
            $table->index('user_id');
            $table->index('closed_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('cash_closings');
    }
};
