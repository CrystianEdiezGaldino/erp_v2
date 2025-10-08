<?php

namespace Database\Seeders;

use App\Models\Role;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $roles = [
            [
                'name' => 'admin',
                'display_name' => 'Administrador',
                'description' => 'Acesso total ao sistema, pode gerenciar usuários, configurações e todos os módulos',
                'active' => true,
            ],
            [
                'name' => 'manager',
                'display_name' => 'Gerente',
                'description' => 'Acesso a relatórios, gestão de produtos, estoque e supervisão geral',
                'active' => true,
            ],
            [
                'name' => 'cashier',
                'display_name' => 'Atendente/Caixa',
                'description' => 'Acesso ao PDV, vendas e atendimento ao cliente',
                'active' => true,
            ],
            [
                'name' => 'kitchen',
                'display_name' => 'Cozinha',
                'description' => 'Acesso aos pedidos da cozinha e controle de produção',
                'active' => true,
            ],
            [
                'name' => 'waiter',
                'display_name' => 'Garçom',
                'description' => 'Acesso aos pedidos das mesas e atendimento',
                'active' => true,
            ],
        ];

        foreach ($roles as $roleData) {
            Role::firstOrCreate(
                ['name' => $roleData['name']],
                $roleData
            );
        }
    }
}
