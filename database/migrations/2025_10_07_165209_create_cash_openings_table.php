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
        Schema::create('cash_openings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('cash_register_id')->constrained()->onDelete('cascade'); // Caixa
            $table->foreignId('user_id')->constrained()->onDelete('cascade'); // Usuário responsável
            $table->decimal('initial_amount', 10, 2); // Valor inicial (fundo de troco)
            $table->datetime('opened_at'); // Data/hora da abertura
            $table->text('notes')->nullable(); // Observações da abertura
            $table->timestamps();
            
            // Índices
            $table->index(['cash_register_id', 'opened_at']);
            $table->index('user_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('cash_openings');
    }
};
