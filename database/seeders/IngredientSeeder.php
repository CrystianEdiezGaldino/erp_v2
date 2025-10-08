<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Ingredient;

class IngredientSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $ingredients = [
            // Carnes
            [
                'name' => 'Carne Bovina (Patinho)',
                'description' => 'Carne bovina magra para hambúrgueres',
                'unit' => 'kg',
                'current_stock' => 50.000,
                'minimum_stock' => 10.000,
                'cost_per_unit' => 25.90,
                'supplier_id' => 2, // Fornecedor de Carnes Premium
                'barcode' => '7891234567890',
                'perishable' => true,
                'active' => true,
            ],
            [
                'name' => 'Frango (Peito)',
                'description' => 'Peito de frango sem osso',
                'unit' => 'kg',
                'current_stock' => 30.000,
                'minimum_stock' => 8.000,
                'cost_per_unit' => 18.50,
                'supplier_id' => 2,
                'barcode' => '7891234567891',
                'perishable' => true,
                'active' => true,
            ],
            
            // Laticínios
            [
                'name' => 'Queijo Mussarela',
                'description' => 'Queijo mussarela fatiado',
                'unit' => 'kg',
                'current_stock' => 15.000,
                'minimum_stock' => 3.000,
                'cost_per_unit' => 32.00,
                'supplier_id' => 4, // Laticínios Frescos
                'barcode' => '7891234567892',
                'perishable' => true,
                'active' => true,
            ],
            [
                'name' => 'Leite Integral',
                'description' => 'Leite integral tipo A',
                'unit' => 'L',
                'current_stock' => 100.000,
                'minimum_stock' => 20.000,
                'cost_per_unit' => 4.50,
                'supplier_id' => 4,
                'barcode' => '7891234567893',
                'perishable' => true,
                'active' => true,
            ],
            
            // Vegetais
            [
                'name' => 'Tomate',
                'description' => 'Tomate maduro para saladas',
                'unit' => 'kg',
                'current_stock' => 25.000,
                'minimum_stock' => 5.000,
                'cost_per_unit' => 6.80,
                'supplier_id' => 3, // Hortifruti do Mercado
                'barcode' => '7891234567894',
                'perishable' => true,
                'active' => true,
            ],
            [
                'name' => 'Alface',
                'description' => 'Alface americana fresca',
                'unit' => 'un',
                'current_stock' => 50.000,
                'minimum_stock' => 10.000,
                'cost_per_unit' => 2.50,
                'supplier_id' => 3,
                'barcode' => '7891234567895',
                'perishable' => true,
                'active' => true,
            ],
            [
                'name' => 'Cebola',
                'description' => 'Cebola branca',
                'unit' => 'kg',
                'current_stock' => 20.000,
                'minimum_stock' => 5.000,
                'cost_per_unit' => 4.20,
                'supplier_id' => 3,
                'barcode' => '7891234567896',
                'perishable' => false,
                'active' => true,
            ],
            
            // Pães e Massas
            [
                'name' => 'Pão de Hambúrguer',
                'description' => 'Pão brioche para hambúrguer',
                'unit' => 'un',
                'current_stock' => 200.000,
                'minimum_stock' => 50.000,
                'cost_per_unit' => 1.20,
                'supplier_id' => 6, // Padaria Ingredientes
                'barcode' => '7891234567897',
                'perishable' => true,
                'active' => true,
            ],
            [
                'name' => 'Massa de Pizza',
                'description' => 'Massa de pizza pré-assada',
                'unit' => 'un',
                'current_stock' => 100.000,
                'minimum_stock' => 20.000,
                'cost_per_unit' => 3.50,
                'supplier_id' => 6,
                'barcode' => '7891234567898',
                'perishable' => true,
                'active' => true,
            ],
            
            // Bebidas
            [
                'name' => 'Refrigerante Cola 2L',
                'description' => 'Refrigerante de cola 2 litros',
                'unit' => 'un',
                'current_stock' => 48.000,
                'minimum_stock' => 12.000,
                'cost_per_unit' => 4.80,
                'supplier_id' => 5, // Bebidas e Refrigerantes
                'barcode' => '7891234567899',
                'perishable' => false,
                'active' => true,
            ],
            [
                'name' => 'Água Mineral 500ml',
                'description' => 'Água mineral sem gás',
                'unit' => 'un',
                'current_stock' => 120.000,
                'minimum_stock' => 24.000,
                'cost_per_unit' => 1.50,
                'supplier_id' => 5,
                'barcode' => '7891234567800',
                'perishable' => false,
                'active' => true,
            ],
            
            // Condimentos e Temperos
            [
                'name' => 'Sal Refinado',
                'description' => 'Sal refinado iodado',
                'unit' => 'kg',
                'current_stock' => 10.000,
                'minimum_stock' => 2.000,
                'cost_per_unit' => 2.80,
                'supplier_id' => 1, // Distribuidora Alimentos
                'barcode' => '7891234567801',
                'perishable' => false,
                'active' => true,
            ],
            [
                'name' => 'Óleo de Soja',
                'description' => 'Óleo de soja refinado',
                'unit' => 'L',
                'current_stock' => 20.000,
                'minimum_stock' => 5.000,
                'cost_per_unit' => 8.90,
                'supplier_id' => 1,
                'barcode' => '7891234567802',
                'perishable' => false,
                'active' => true,
            ],
            
            // Açaí
            [
                'name' => 'Polpa de Açaí',
                'description' => 'Polpa de açaí congelada',
                'unit' => 'kg',
                'current_stock' => 30.000,
                'minimum_stock' => 8.000,
                'cost_per_unit' => 15.00,
                'supplier_id' => 1,
                'barcode' => '7891234567803',
                'perishable' => true,
                'active' => true,
            ],
            [
                'name' => 'Granola',
                'description' => 'Granola tradicional',
                'unit' => 'kg',
                'current_stock' => 10.000,
                'minimum_stock' => 2.000,
                'cost_per_unit' => 12.50,
                'supplier_id' => 1,
                'barcode' => '7891234567804',
                'perishable' => false,
                'active' => true,
            ],
        ];

        foreach ($ingredients as $ingredient) {
            Ingredient::create($ingredient);
        }
    }
}
