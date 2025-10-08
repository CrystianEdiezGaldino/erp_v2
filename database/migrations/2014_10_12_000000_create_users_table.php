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
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('email')->unique();
            $table->timestamp('email_verified_at')->nullable();
            $table->string('password');
            $table->string('cpf', 11)->unique()->nullable(); // CPF do colaborador
            $table->string('phone', 15)->nullable(); // Telefone
            $table->date('birth_date')->nullable(); // Data de nascimento
            $table->date('hire_date')->nullable(); // Data de contratação
            $table->decimal('salary', 10, 2)->nullable(); // Salário
            $table->boolean('active')->default(true); // Status ativo/inativo
            $table->timestamp('last_login_at')->nullable(); // Último login
            $table->string('avatar')->nullable(); // Foto do usuário
            $table->text('notes')->nullable(); // Observações
            $table->rememberToken();
            $table->timestamps();
            
            // Índices para performance (ajustados para MySQL)
            $table->index('active');
            $table->index('cpf');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('users');
    }
};
