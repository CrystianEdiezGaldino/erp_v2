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
        Schema::create('role_permission', function (Blueprint $table) {
            $table->id();
            $table->foreignId('role_id')->constrained()->onDelete('cascade');
            $table->foreignId('permission_id')->constrained()->onDelete('cascade');
            $table->timestamp('assigned_at')->useCurrent(); // Data de atribuição
            $table->foreignId('assigned_by')->nullable()->constrained('users'); // Quem atribuiu
            $table->boolean('active')->default(true); // Status ativo/inativo
            $table->timestamps();
            
            // Índices para performance
            $table->unique(['role_id', 'permission_id']);
            $table->index(['role_id', 'active']);
            $table->index(['permission_id', 'active']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('role_permission');
    }
};
