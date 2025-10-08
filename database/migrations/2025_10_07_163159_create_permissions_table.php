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
        Schema::create('permissions', function (Blueprint $table) {
            $table->id();
            $table->string('name')->unique(); // ex: manage_users, open_cash, close_cash
            $table->string('display_name'); // Nome para exibição
            $table->text('description')->nullable(); // Descrição da permissão
            $table->string('module'); // Módulo (users, cash, products, stock, reports)
            $table->boolean('active')->default(true); // Status ativo/inativo
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('permissions');
    }
};
