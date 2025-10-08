<?php

namespace Database\Seeders;

use App\Models\Role;
use App\Models\Permission;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class RolePermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Definir permissões por papel
        $rolePermissions = [
            'admin' => [
                // Administrador tem todas as permissões
                'users.view', 'users.create', 'users.edit', 'users.delete', 'users.manage_roles',
                'pos.access', 'pos.sell', 'pos.cancel_sale', 'pos.discount', 'pos.cash_management',
                'products.view', 'products.create', 'products.edit', 'products.delete', 'products.manage_categories',
                'inventory.view', 'inventory.adjust', 'inventory.transfer', 'inventory.receive',
                'reports.sales', 'reports.inventory', 'reports.financial', 'reports.export',
                'kitchen.view_orders', 'kitchen.update_status', 'kitchen.manage_queue',
                'settings.view', 'settings.edit',
            ],
            'manager' => [
                // Gerente tem acesso a relatórios, produtos, estoque e supervisão
                'users.view',
                'pos.access', 'pos.sell', 'pos.cancel_sale', 'pos.discount', 'pos.cash_management',
                'products.view', 'products.create', 'products.edit', 'products.manage_categories',
                'inventory.view', 'inventory.adjust', 'inventory.transfer', 'inventory.receive',
                'reports.sales', 'reports.inventory', 'reports.financial', 'reports.export',
                'kitchen.view_orders', 'kitchen.manage_queue',
                'settings.view',
            ],
            'cashier' => [
                // Atendente/Caixa tem acesso ao PDV e vendas
                'pos.access', 'pos.sell', 'pos.discount',
                'products.view',
                'inventory.view',
            ],
            'kitchen' => [
                // Cozinha tem acesso aos pedidos e controle de produção
                'kitchen.view_orders', 'kitchen.update_status',
                'products.view',
                'inventory.view',
            ],
            'waiter' => [
                // Garçom tem acesso aos pedidos das mesas
                'pos.access', 'pos.sell',
                'products.view',
                'kitchen.view_orders',
            ],
        ];

        foreach ($rolePermissions as $roleName => $permissions) {
            $role = Role::where('name', $roleName)->first();
            
            if ($role) {
                foreach ($permissions as $permissionName) {
                    $permission = Permission::where('name', $permissionName)->first();
                    
                    if ($permission) {
                        // Verificar se a associação já existe
                        if (!$role->permissions()->where('permission_id', $permission->id)->exists()) {
                            $role->permissions()->attach($permission->id, [
                                'assigned_at' => now(),
                                'assigned_by' => 1, // Assumindo que será o admin (ID 1)
                                'active' => true,
                                'created_at' => now(),
                                'updated_at' => now(),
                            ]);
                        }
                    }
                }
            }
        }
    }
}
