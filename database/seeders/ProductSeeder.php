<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Product;
use App\Models\ProductComposition;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Produtos de Bebidas
        $products = [
            [
                'name' => 'Refrigerante Cola 2L',
                'description' => 'Refrigerante de cola 2 litros gelado',
                'category_id' => 1, // Bebidas
                'sale_price' => 8.50,
                'cost_price' => 4.80,
                'profit_margin' => 77.08,
                'barcode' => '7891000001001',
                'sku' => 'BEB001',
                'preparation_time' => 0,
                'available' => true,
                'active' => true,
                'sort_order' => 1,
                'ingredients' => [
                    ['ingredient_id' => 10, 'quantity' => 1.000, 'cost' => 4.80], // Refrigerante Cola 2L
                ]
            ],
            [
                'name' => 'Água Mineral 500ml',
                'description' => 'Água mineral sem gás gelada',
                'category_id' => 1,
                'sale_price' => 3.00,
                'cost_price' => 1.50,
                'profit_margin' => 100.00,
                'barcode' => '7891000001002',
                'sku' => 'BEB002',
                'preparation_time' => 0,
                'available' => true,
                'active' => true,
                'sort_order' => 2,
                'ingredients' => [
                    ['ingredient_id' => 11, 'quantity' => 1.000, 'cost' => 1.50], // Água Mineral 500ml
                ]
            ],
            
            // Produtos de Lanches
            [
                'name' => 'Hambúrguer Tradicional',
                'description' => 'Hambúrguer com carne bovina, queijo, alface, tomate e cebola',
                'category_id' => 2, // Lanches
                'sale_price' => 18.90,
                'cost_price' => 8.45,
                'profit_margin' => 123.67,
                'barcode' => '7891000002001',
                'sku' => 'LAN001',
                'preparation_time' => 15,
                'available' => true,
                'active' => true,
                'sort_order' => 1,
                'ingredients' => [
                    ['ingredient_id' => 1, 'quantity' => 0.150, 'cost' => 3.89], // Carne Bovina
                    ['ingredient_id' => 3, 'quantity' => 0.050, 'cost' => 1.60], // Queijo Mussarela
                    ['ingredient_id' => 8, 'quantity' => 1.000, 'cost' => 1.20], // Pão de Hambúrguer
                    ['ingredient_id' => 5, 'quantity' => 0.100, 'cost' => 0.68], // Tomate
                    ['ingredient_id' => 6, 'quantity' => 2.000, 'cost' => 0.50], // Alface (2 folhas)
                    ['ingredient_id' => 7, 'quantity' => 0.020, 'cost' => 0.08], // Cebola
                    ['ingredient_id' => 13, 'quantity' => 0.020, 'cost' => 0.18], // Óleo de Soja
                    ['ingredient_id' => 12, 'quantity' => 0.005, 'cost' => 0.01], // Sal
                ]
            ],
            [
                'name' => 'Hambúrguer de Frango',
                'description' => 'Hambúrguer com peito de frango grelhado, queijo, alface e tomate',
                'category_id' => 2,
                'sale_price' => 16.90,
                'cost_price' => 7.31,
                'profit_margin' => 131.19,
                'barcode' => '7891000002002',
                'sku' => 'LAN002',
                'preparation_time' => 12,
                'available' => true,
                'active' => true,
                'sort_order' => 2,
                'ingredients' => [
                    ['ingredient_id' => 2, 'quantity' => 0.150, 'cost' => 2.78], // Frango
                    ['ingredient_id' => 3, 'quantity' => 0.050, 'cost' => 1.60], // Queijo Mussarela
                    ['ingredient_id' => 8, 'quantity' => 1.000, 'cost' => 1.20], // Pão de Hambúrguer
                    ['ingredient_id' => 5, 'quantity' => 0.100, 'cost' => 0.68], // Tomate
                    ['ingredient_id' => 6, 'quantity' => 2.000, 'cost' => 0.50], // Alface
                    ['ingredient_id' => 13, 'quantity' => 0.015, 'cost' => 0.13], // Óleo de Soja
                    ['ingredient_id' => 12, 'quantity' => 0.003, 'cost' => 0.01], // Sal
                ]
            ],
            
            // Produtos de Pizza
            [
                'name' => 'Pizza Margherita',
                'description' => 'Pizza com molho de tomate, mussarela e manjericão',
                'category_id' => 5, // Pizzas
                'sale_price' => 32.90,
                'cost_price' => 12.18,
                'profit_margin' => 170.20,
                'barcode' => '7891000005001',
                'sku' => 'PIZ001',
                'preparation_time' => 20,
                'available' => true,
                'active' => true,
                'sort_order' => 1,
                'ingredients' => [
                    ['ingredient_id' => 9, 'quantity' => 1.000, 'cost' => 3.50], // Massa de Pizza
                    ['ingredient_id' => 3, 'quantity' => 0.200, 'cost' => 6.40], // Queijo Mussarela
                    ['ingredient_id' => 5, 'quantity' => 0.300, 'cost' => 2.04], // Tomate
                    ['ingredient_id' => 13, 'quantity' => 0.020, 'cost' => 0.18], // Óleo de Soja
                    ['ingredient_id' => 12, 'quantity' => 0.002, 'cost' => 0.01], // Sal
                ]
            ],
            
            // Produtos de Açaí
            [
                'name' => 'Açaí 300ml',
                'description' => 'Açaí cremoso com granola',
                'category_id' => 8, // Açaí
                'sale_price' => 12.90,
                'cost_price' => 5.25,
                'profit_margin' => 145.71,
                'barcode' => '7891000008001',
                'sku' => 'ACA001',
                'preparation_time' => 5,
                'available' => true,
                'active' => true,
                'sort_order' => 1,
                'ingredients' => [
                    ['ingredient_id' => 14, 'quantity' => 0.300, 'cost' => 4.50], // Polpa de Açaí
                    ['ingredient_id' => 15, 'quantity' => 0.060, 'cost' => 0.75], // Granola
                ]
            ],
            [
                'name' => 'Açaí 500ml',
                'description' => 'Açaí cremoso com granola - tamanho grande',
                'category_id' => 8,
                'sale_price' => 18.90,
                'cost_price' => 8.75,
                'profit_margin' => 116.00,
                'barcode' => '7891000008002',
                'sku' => 'ACA002',
                'preparation_time' => 5,
                'available' => true,
                'active' => true,
                'sort_order' => 2,
                'ingredients' => [
                    ['ingredient_id' => 14, 'quantity' => 0.500, 'cost' => 7.50], // Polpa de Açaí
                    ['ingredient_id' => 15, 'quantity' => 0.100, 'cost' => 1.25], // Granola
                ]
            ],
            
            // Produtos de Saladas
            [
                'name' => 'Salada Verde',
                'description' => 'Salada com alface, tomate e cebola',
                'category_id' => 7, // Saladas
                'sale_price' => 8.90,
                'cost_price' => 3.36,
                'profit_margin' => 164.88,
                'barcode' => '7891000007001',
                'sku' => 'SAL001',
                'preparation_time' => 8,
                'available' => true,
                'active' => true,
                'sort_order' => 1,
                'ingredients' => [
                    ['ingredient_id' => 6, 'quantity' => 5.000, 'cost' => 1.25], // Alface (5 folhas)
                    ['ingredient_id' => 5, 'quantity' => 0.200, 'cost' => 1.36], // Tomate
                    ['ingredient_id' => 7, 'quantity' => 0.050, 'cost' => 0.21], // Cebola
                    ['ingredient_id' => 13, 'quantity' => 0.010, 'cost' => 0.09], // Óleo de Soja
                    ['ingredient_id' => 12, 'quantity' => 0.002, 'cost' => 0.01], // Sal
                ]
            ],
        ];

        foreach ($products as $productData) {
            $ingredients = $productData['ingredients'];
            unset($productData['ingredients']);
            
            $product = Product::create($productData);
            
            // Criar composições do produto
            foreach ($ingredients as $ingredient) {
                ProductComposition::create([
                    'product_id' => $product->id,
                    'ingredient_id' => $ingredient['ingredient_id'],
                    'quantity' => $ingredient['quantity'],
                    'cost' => $ingredient['cost'],
                ]);
            }
        }
    }
}
