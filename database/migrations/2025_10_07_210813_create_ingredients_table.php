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
        Schema::create('ingredients', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->text('description')->nullable();
            $table->string('unit'); // kg, g, l, ml, unidade, etc.
            $table->decimal('current_stock', 10, 3)->default(0); // Estoque atual
            $table->decimal('minimum_stock', 10, 3)->default(0); // Estoque mínimo
            $table->decimal('cost_per_unit', 10, 2)->default(0); // Custo por unidade
            $table->date('expiry_date')->nullable(); // Data de validade
            $table->foreignId('supplier_id')->nullable()->constrained()->onDelete('set null');
            $table->string('barcode')->nullable();
            $table->boolean('perishable')->default(false); // Se é perecível
            $table->boolean('active')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ingredients');
    }
};
