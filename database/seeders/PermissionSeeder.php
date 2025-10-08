<?php

namespace Database\Seeders;

use App\Models\Permission;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class PermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $permissions = [
            // Módulo de Usuários
            ['name' => 'users.view', 'display_name' => 'Visualizar Usuários', 'description' => 'Pode visualizar lista de usuários', 'module' => 'users'],
            ['name' => 'users.create', 'display_name' => 'Criar Usuários', 'description' => 'Pode criar novos usuários', 'module' => 'users'],
            ['name' => 'users.edit', 'display_name' => 'Editar Usuários', 'description' => 'Pode editar dados de usuários', 'module' => 'users'],
            ['name' => 'users.delete', 'display_name' => 'Excluir Usuários', 'description' => 'Pode excluir usuários', 'module' => 'users'],
            ['name' => 'users.manage_roles', 'display_name' => 'Gerenciar Papéis', 'description' => 'Pode atribuir/remover papéis de usuários', 'module' => 'users'],

            // Módulo PDV/Caixa
            ['name' => 'pos.access', 'display_name' => 'Acessar PDV', 'description' => 'Pode acessar o sistema de PDV', 'module' => 'pos'],
            ['name' => 'pos.sell', 'display_name' => 'Realizar Vendas', 'description' => 'Pode processar vendas no PDV', 'module' => 'pos'],
            ['name' => 'pos.cancel_sale', 'display_name' => 'Cancelar Vendas', 'description' => 'Pode cancelar vendas', 'module' => 'pos'],
            ['name' => 'pos.discount', 'display_name' => 'Aplicar Descontos', 'description' => 'Pode aplicar descontos nas vendas', 'module' => 'pos'],
            ['name' => 'pos.cash_management', 'display_name' => 'Gerenciar Caixa', 'description' => 'Pode abrir/fechar caixa e gerenciar dinheiro', 'module' => 'pos'],

            // Módulo de Produtos
            ['name' => 'products.view', 'display_name' => 'Visualizar Produtos', 'description' => 'Pode visualizar lista de produtos', 'module' => 'products'],
            ['name' => 'products.create', 'display_name' => 'Criar Produtos', 'description' => 'Pode criar novos produtos', 'module' => 'products'],
            ['name' => 'products.edit', 'display_name' => 'Editar Produtos', 'description' => 'Pode editar dados de produtos', 'module' => 'products'],
            ['name' => 'products.delete', 'display_name' => 'Excluir Produtos', 'description' => 'Pode excluir produtos', 'module' => 'products'],
            ['name' => 'products.manage_categories', 'display_name' => 'Gerenciar Categorias', 'description' => 'Pode criar/editar categorias de produtos', 'module' => 'products'],

            // Módulo de Estoque
            ['name' => 'inventory.view', 'display_name' => 'Visualizar Estoque', 'description' => 'Pode visualizar níveis de estoque', 'module' => 'inventory'],
            ['name' => 'inventory.adjust', 'display_name' => 'Ajustar Estoque', 'description' => 'Pode fazer ajustes no estoque', 'module' => 'inventory'],
            ['name' => 'inventory.transfer', 'display_name' => 'Transferir Estoque', 'description' => 'Pode transferir produtos entre locais', 'module' => 'inventory'],
            ['name' => 'inventory.receive', 'display_name' => 'Receber Produtos', 'description' => 'Pode registrar entrada de produtos', 'module' => 'inventory'],

            // Módulo de Relatórios
            ['name' => 'reports.sales', 'display_name' => 'Relatórios de Vendas', 'description' => 'Pode visualizar relatórios de vendas', 'module' => 'reports'],
            ['name' => 'reports.inventory', 'display_name' => 'Relatórios de Estoque', 'description' => 'Pode visualizar relatórios de estoque', 'module' => 'reports'],
            ['name' => 'reports.financial', 'display_name' => 'Relatórios Financeiros', 'description' => 'Pode visualizar relatórios financeiros', 'module' => 'reports'],
            ['name' => 'reports.export', 'display_name' => 'Exportar Relatórios', 'description' => 'Pode exportar relatórios em PDF/Excel', 'module' => 'reports'],

            // Módulo de Cozinha
            ['name' => 'kitchen.view_orders', 'display_name' => 'Visualizar Pedidos', 'description' => 'Pode visualizar pedidos da cozinha', 'module' => 'kitchen'],
            ['name' => 'kitchen.update_status', 'display_name' => 'Atualizar Status', 'description' => 'Pode atualizar status dos pedidos', 'module' => 'kitchen'],
            ['name' => 'kitchen.manage_queue', 'display_name' => 'Gerenciar Fila', 'description' => 'Pode organizar fila de pedidos', 'module' => 'kitchen'],

            // Módulo de Configurações
            ['name' => 'settings.view', 'display_name' => 'Visualizar Configurações', 'description' => 'Pode visualizar configurações do sistema', 'module' => 'settings'],
            ['name' => 'settings.edit', 'display_name' => 'Editar Configurações', 'description' => 'Pode editar configurações do sistema', 'module' => 'settings'],
        ];

        foreach ($permissions as $permissionData) {
            $permissionData['active'] = true;
            Permission::firstOrCreate(
                ['name' => $permissionData['name']],
                $permissionData
            );
        }
    }
}
