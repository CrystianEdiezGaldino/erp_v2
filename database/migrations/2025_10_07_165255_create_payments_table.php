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
        Schema::create('payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('sale_id')->constrained()->onDelete('cascade'); // Venda relacionada
            $table->foreignId('payment_method_id')->constrained()->onDelete('cascade'); // Forma de pagamento
            $table->decimal('amount', 10, 2); // Valor pago nesta forma
            $table->decimal('received_amount', 10, 2)->nullable(); // Valor recebido (para dinheiro)
            $table->decimal('change_amount', 10, 2)->default(0); // Troco dado
            $table->string('authorization_code')->nullable(); // Código de autorização (cartão)
            $table->string('transaction_id')->nullable(); // ID da transação
            $table->text('notes')->nullable(); // Observações do pagamento
            $table->timestamps();
            
            // Índices
            $table->index('sale_id');
            $table->index('payment_method_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('payments');
    }
};
