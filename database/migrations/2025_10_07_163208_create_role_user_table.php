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
        Schema::create('role_user', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->foreignId('role_id')->constrained()->onDelete('cascade');
            $table->timestamp('assigned_at')->useCurrent(); // Data de atribuição
            $table->foreignId('assigned_by')->nullable()->constrained('users'); // Quem atribuiu
            $table->boolean('active')->default(true); // Status ativo/inativo
            $table->timestamps();
            
            // Índices para performance
            $table->unique(['user_id', 'role_id']);
            $table->index(['user_id', 'active']);
            $table->index(['role_id', 'active']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('role_user');
    }
};
