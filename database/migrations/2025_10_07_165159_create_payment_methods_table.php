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
        Schema::create('payment_methods', function (Blueprint $table) {
            $table->id();
            $table->string('name'); // Nome da forma de pagamento (Dinheiro, Cartão, PIX, etc.)
            $table->string('display_name'); // Nome para exibição
            $table->text('description')->nullable(); // Descrição da forma de pagamento
            $table->boolean('requires_change')->default(false); // Se precisa de troco (dinheiro)
            $table->boolean('requires_authorization')->default(false); // Se precisa de autorização
            $table->decimal('fee_percentage', 5, 2)->default(0); // Taxa percentual
            $table->decimal('fee_fixed', 10, 2)->default(0); // Taxa fixa
            $table->boolean('active')->default(true); // Status ativo/inativo
            $table->integer('sort_order')->default(0); // Ordem de exibição
            $table->timestamps();
            
            // Índices
            $table->index('active');
            $table->index('sort_order');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('payment_methods');
    }
};
