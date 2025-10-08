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
        Schema::create('sale_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('sale_id')->constrained()->onDelete('cascade'); // Venda relacionada
            $table->string('product_name'); // Nome do produto (snapshot)
            $table->string('product_code')->nullable(); // Código do produto (snapshot)
            $table->decimal('unit_price', 10, 2); // Preço unitário no momento da venda
            $table->integer('quantity'); // Quantidade vendida
            $table->decimal('subtotal', 10, 2); // Subtotal do item (unit_price * quantity)
            $table->text('notes')->nullable(); // Observações do item
            $table->timestamps();
            
            // Índices
            $table->index('sale_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sale_items');
    }
};
