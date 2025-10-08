<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;
use App\Models\ProductComposition;
use App\Models\Ingredient;
use App\Models\Category;

class TestProductsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Garantir que temos uma categoria
        $category = Category::firstOrCreate(
            ['name' => 'Lanches'],
            [
                'description' => 'Lanches e hambúrgueres',
                'active' => true,
                'sort_order' => 1
            ]
        );

        // Criar ingredientes básicos se não existirem
        $tomate = Ingredient::firstOrCreate(
            ['name' => 'Tomate'],
            [
                'description' => 'Tomate fresco para saladas',
                'unit' => 'g',
                'current_stock' => 5000.000, // 5kg
                'minimum_stock' => 1000.000,
                'cost_per_unit' => 0.0068, // R$ 6,80/kg = R$ 0,0068/g
                'active' => true,
                'perishable' => true
            ]
        );

        $alface = Ingredient::firstOrCreate(
            ['name' => 'Alface'],
            [
                'description' => 'Alface americana fresca',
                'unit' => 'g',
                'current_stock' => 3000.000, // 3kg
                'minimum_stock' => 500.000,
                'cost_per_unit' => 0.0050, // R$ 5,00/kg = R$ 0,0050/g
                'active' => true,
                'perishable' => true
            ]
        );

        $queijo = Ingredient::firstOrCreate(
            ['name' => 'Queijo Mussarela'],
            [
                'description' => 'Queijo mussarela fatiado',
                'unit' => 'g',
                'current_stock' => 2000.000, // 2kg
                'minimum_stock' => 500.000,
                'cost_per_unit' => 0.0320, // R$ 32,00/kg
                'active' => true,
                'perishable' => true
            ]
        );

        $hamburguer = Ingredient::firstOrCreate(
            ['name' => 'Hambúrguer Bovino'],
            [
                'description' => 'Disco de hambúrguer 150g',
                'unit' => 'un',
                'current_stock' => 100.000,
                'minimum_stock' => 20.000,
                'cost_per_unit' => 3.50,
                'active' => true,
                'perishable' => true
            ]
        );

        $pao = Ingredient::firstOrCreate(
            ['name' => 'Pão para Hambúrguer'],
            [
                'description' => 'Pão tipo brioche',
                'unit' => 'un',
                'current_stock' => 200.000,
                'minimum_stock' => 50.000,
                'cost_per_unit' => 1.20,
                'active' => true,
                'perishable' => true
            ]
        );

        $milho = Ingredient::firstOrCreate(
            ['name' => 'Milho Verde'],
            [
                'description' => 'Milho verde em conserva',
                'unit' => 'g',
                'current_stock' => 2000.000,
                'minimum_stock' => 500.000,
                'cost_per_unit' => 0.0080,
                'active' => true,
                'perishable' => false
            ]
        );

        // Produtos de teste
        $products = [
            [
                'name' => 'X-Salada',
                'description' => 'Hambúrguer com salada (alface, tomate), queijo',
                'category_id' => $category->id,
                'sale_price' => 15.90,
                'barcode' => 'XSAL001',
                'sku' => 'XSAL001',
                'preparation_time' => 10,
                'available' => true,
                'active' => true,
                'sort_order' => 1,
                'compositions' => [
                    ['ingredient' => $pao, 'quantity' => 1.000],        // 1 pão
                    ['ingredient' => $hamburguer, 'quantity' => 1.000], // 1 hambúrguer
                    ['ingredient' => $queijo, 'quantity' => 50.000],    // 50g de queijo
                    ['ingredient' => $tomate, 'quantity' => 100.000],   // 100g de tomate
                    ['ingredient' => $alface, 'quantity' => 50.000],    // 50g de alface
                ]
            ],
            [
                'name' => 'X-Bacon',
                'description' => 'Hambúrguer com bacon, queijo, alface e tomate',
                'category_id' => $category->id,
                'sale_price' => 18.90,
                'barcode' => 'XBAC001',
                'sku' => 'XBAC001',
                'preparation_time' => 12,
                'available' => true,
                'active' => true,
                'sort_order' => 2,
                'compositions' => [
                    ['ingredient' => $pao, 'quantity' => 1.000],
                    ['ingredient' => $hamburguer, 'quantity' => 1.000],
                    ['ingredient' => $queijo, 'quantity' => 50.000],
                    ['ingredient' => $tomate, 'quantity' => 100.000],
                    ['ingredient' => $alface, 'quantity' => 50.000],
                ]
            ],
            [
                'name' => 'X-Tudo',
                'description' => 'Hambúrguer completo com todos os ingredientes',
                'category_id' => $category->id,
                'sale_price' => 22.90,
                'barcode' => 'XTUD001',
                'sku' => 'XTUD001',
                'preparation_time' => 15,
                'available' => true,
                'active' => true,
                'sort_order' => 3,
                'compositions' => [
                    ['ingredient' => $pao, 'quantity' => 1.000],
                    ['ingredient' => $hamburguer, 'quantity' => 1.000],
                    ['ingredient' => $queijo, 'quantity' => 80.000],
                    ['ingredient' => $tomate, 'quantity' => 100.000],
                    ['ingredient' => $alface, 'quantity' => 50.000],
                    ['ingredient' => $milho, 'quantity' => 50.000],
                ]
            ]
        ];

        foreach ($products as $productData) {
            $compositions = $productData['compositions'];
            unset($productData['compositions']);
            
            // Calcular custo do produto baseado nos ingredientes
            $costPrice = 0;
            foreach ($compositions as $comp) {
                $costPrice += $comp['ingredient']->cost_per_unit * $comp['quantity'];
            }
            
            $productData['cost_price'] = $costPrice;
            
            // Calcular margem de lucro
            if ($costPrice > 0) {
                $productData['profit_margin'] = (($productData['sale_price'] - $costPrice) / $costPrice) * 100;
            } else {
                $productData['profit_margin'] = 0;
            }
            
            // Criar ou atualizar produto
            $product = Product::updateOrCreate(
                ['sku' => $productData['sku']],
                $productData
            );
            
            // Remover composições antigas
            $product->compositions()->delete();
            
            // Criar composições do produto
            foreach ($compositions as $comp) {
                ProductComposition::create([
                    'product_id' => $product->id,
                    'ingredient_id' => $comp['ingredient']->id,
                    'quantity' => $comp['quantity'],
                    'cost' => $comp['ingredient']->cost_per_unit * $comp['quantity'],
                ]);
            }
        }

        $this->command->info('✅ Produtos de teste criados com sucesso!');
        $this->command->info('   - X-Salada (R$ 15,90)');
        $this->command->info('   - X-Bacon (R$ 18,90)');
        $this->command->info('   - X-Tudo (R$ 22,90)');
    }
}

