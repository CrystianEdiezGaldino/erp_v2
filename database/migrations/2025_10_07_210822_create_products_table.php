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
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->text('description')->nullable();
            $table->foreignId('category_id')->constrained()->onDelete('cascade');
            $table->decimal('sale_price', 10, 2); // Preço de venda
            $table->decimal('cost_price', 10, 2)->default(0); // Custo calculado automaticamente
            $table->decimal('profit_margin', 5, 2)->nullable(); // Margem de lucro em %
            $table->string('barcode')->nullable();
            $table->string('sku')->nullable(); // Código do produto
            $table->string('image')->nullable(); // Caminho da imagem
            $table->integer('preparation_time')->default(0); // Tempo de preparo em minutos
            $table->boolean('available')->default(true); // Disponível para venda
            $table->boolean('active')->default(true);
            $table->integer('sort_order')->default(0); // Ordem de exibição
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
