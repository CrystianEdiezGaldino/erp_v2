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
        Schema::create('stock_movements', function (Blueprint $table) {
            $table->id();
            $table->foreignId('ingredient_id')->constrained()->onDelete('cascade');
            $table->enum('type', ['in', 'out']); // Entrada ou saída
            $table->enum('reason', ['purchase', 'sale', 'adjustment', 'waste', 'transfer']); // Motivo da movimentação
            $table->decimal('quantity', 10, 3); // Quantidade movimentada
            $table->decimal('unit_cost', 10, 2)->nullable(); // Custo unitário (para entradas)
            $table->decimal('total_cost', 10, 2)->nullable(); // Custo total da movimentação
            $table->decimal('stock_before', 10, 3); // Estoque antes da movimentação
            $table->decimal('stock_after', 10, 3); // Estoque após a movimentação
            $table->foreignId('user_id')->constrained()->onDelete('cascade'); // Usuário responsável
            $table->foreignId('sale_id')->nullable()->constrained()->onDelete('set null'); // Venda relacionada (se aplicável)
            $table->text('notes')->nullable(); // Observações
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('stock_movements');
    }
};
