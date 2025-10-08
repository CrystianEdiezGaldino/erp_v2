<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Supplier;

class SupplierSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $suppliers = [
            [
                'name' => 'Distribuidora Alimentos Ltda',
                'contact_name' => 'João Silva',
                'email' => 'joao@distribuidoraalimentos.com.br',
                'phone' => '(11) 3456-7890',
                'cnpj_cpf' => '12.345.678/0001-90',
                'address' => 'Rua das Flores, 123',
                'city' => 'São Paulo',
                'state' => 'SP',
                'zip_code' => '01234-567',
                'active' => true,
            ],
            [
                'name' => 'Fornecedor de Carnes Premium',
                'contact_name' => 'Maria Santos',
                'email' => 'maria@carnespremium.com.br',
                'phone' => '(11) 2345-6789',
                'cnpj_cpf' => '23.456.789/0001-01',
                'address' => 'Av. Principal, 456',
                'city' => 'São Paulo',
                'state' => 'SP',
                'zip_code' => '02345-678',
                'active' => true,
            ],
            [
                'name' => 'Hortifruti do Mercado',
                'contact_name' => 'Pedro Oliveira',
                'email' => 'pedro@hortifrutimercado.com.br',
                'phone' => '(11) 3456-7891',
                'cnpj_cpf' => '34.567.890/0001-12',
                'address' => 'Rua do Comércio, 789',
                'city' => 'São Paulo',
                'state' => 'SP',
                'zip_code' => '03456-789',
                'active' => true,
            ],
            [
                'name' => 'Laticínios Frescos S.A.',
                'contact_name' => 'Ana Costa',
                'email' => 'ana@laticiniosfrescos.com.br',
                'phone' => '(11) 4567-8901',
                'cnpj_cpf' => '45.678.901/0001-23',
                'address' => 'Estrada Rural, 321',
                'city' => 'Campinas',
                'state' => 'SP',
                'zip_code' => '04567-890',
                'active' => true,
            ],
            [
                'name' => 'Bebidas e Refrigerantes Ltda',
                'contact_name' => 'Carlos Ferreira',
                'email' => 'carlos@bebidasrefri.com.br',
                'phone' => '(11) 5678-9012',
                'cnpj_cpf' => '56.789.012/0001-34',
                'address' => 'Rua Industrial, 654',
                'city' => 'Guarulhos',
                'state' => 'SP',
                'zip_code' => '05678-901',
                'active' => true,
            ],
            [
                'name' => 'Padaria Ingredientes',
                'contact_name' => 'Lucia Mendes',
                'email' => 'lucia@padariaingredientes.com.br',
                'phone' => '(11) 6789-0123',
                'cnpj_cpf' => '67.890.123/0001-45',
                'address' => 'Av. dos Pães, 987',
                'city' => 'São Paulo',
                'state' => 'SP',
                'zip_code' => '06789-012',
                'active' => true,
            ],
        ];

        foreach ($suppliers as $supplier) {
            Supplier::create($supplier);
        }
    }
}
