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
        Schema::create('inventory_adjustments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('ingredient_id')->constrained()->onDelete('cascade');
            $table->enum('type', ['increase', 'decrease']); // Aumento ou diminuição
            $table->enum('reason', ['count', 'damage', 'expiry', 'theft', 'other']); // Motivo do ajuste
            $table->decimal('quantity_before', 10, 3); // Quantidade antes do ajuste
            $table->decimal('quantity_after', 10, 3); // Quantidade após o ajuste
            $table->decimal('difference', 10, 3); // Diferença (pode ser negativa)
            $table->decimal('unit_cost', 10, 2); // Custo unitário no momento do ajuste
            $table->decimal('total_impact', 10, 2); // Impacto financeiro total
            $table->foreignId('user_id')->constrained()->onDelete('cascade'); // Usuário responsável
            $table->text('notes')->nullable(); // Observações sobre o ajuste
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('inventory_adjustments');
    }
};
