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
        Schema::create('sales', function (Blueprint $table) {
            $table->id();
            $table->string('sale_number')->unique(); // Número da venda (sequencial)
            $table->foreignId('cash_opening_id')->constrained()->onDelete('cascade'); // Caixa onde foi realizada
            $table->foreignId('user_id')->constrained()->onDelete('cascade'); // Vendedor/Atendente
            $table->decimal('subtotal', 10, 2); // Subtotal dos itens
            $table->decimal('discount_amount', 10, 2)->default(0); // Valor do desconto
            $table->decimal('total_amount', 10, 2); // Valor total da venda
            $table->enum('status', ['pending', 'completed', 'cancelled'])->default('pending'); // Status da venda
            $table->string('customer_name')->nullable(); // Nome do cliente (opcional)
            $table->string('customer_document')->nullable(); // CPF/CNPJ do cliente (opcional)
            $table->text('notes')->nullable(); // Observações da venda
            $table->datetime('sale_date'); // Data/hora da venda
            $table->timestamps();
            
            // Índices
            $table->index(['cash_opening_id', 'status']);
            $table->index('user_id');
            $table->index('sale_date');
            $table->index('status');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sales');
    }
};
