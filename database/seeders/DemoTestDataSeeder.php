<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Customer;
use App\Models\Product;
use Illuminate\Database\Seeder;

/**
 * Dados mínimos para testar PDV, produtos e cadastro de cliente.
 * Idempotente: pode rodar várias vezes (updateOrCreate / firstOrCreate).
 */
class DemoTestDataSeeder extends Seeder
{
    public function run(): void
    {
        $this->call(PaymentMethodSeeder::class);
        $this->call(CashRegisterSeeder::class);

        $catBebidas = Category::firstOrCreate(
            ['name' => 'Bebidas'],
            ['description' => 'Bebidas quentes e frias', 'active' => true, 'sort_order' => 1]
        );

        $catLanches = Category::firstOrCreate(
            ['name' => 'Lanches'],
            ['description' => 'Sanduíches e lanches', 'active' => true, 'sort_order' => 2]
        );

        $catDoces = Category::firstOrCreate(
            ['name' => 'Doces'],
            ['description' => 'Sobremesas e doces', 'active' => true, 'sort_order' => 3]
        );

        $demoProducts = [
            [
                'sku' => 'DEMO-PDV-001',
                'name' => 'Água Mineral 500ml (demo)',
                'description' => 'Produto demo — pronto para venda no PDV',
                'category_id' => $catBebidas->id,
                'sale_price' => 3.50,
                'cost_price' => 1.80,
                'profit_margin' => 94.44,
                'barcode' => '789DEMO0000001',
                'preparation_time' => 0,
                'available' => true,
                'active' => true,
                'sort_order' => 1,
            ],
            [
                'sku' => 'DEMO-PDV-002',
                'name' => 'Refrigerante Lata 350ml (demo)',
                'description' => 'Produto demo — pronto para venda no PDV',
                'category_id' => $catBebidas->id,
                'sale_price' => 5.00,
                'cost_price' => 2.80,
                'profit_margin' => 78.57,
                'barcode' => '789DEMO0000002',
                'preparation_time' => 0,
                'available' => true,
                'active' => true,
                'sort_order' => 2,
            ],
            [
                'sku' => 'DEMO-PDV-003',
                'name' => 'Sanduíche Natural (demo)',
                'description' => 'Produto demo — pronto para venda no PDV',
                'category_id' => $catLanches->id,
                'sale_price' => 12.90,
                'cost_price' => 6.00,
                'profit_margin' => 115.00,
                'barcode' => '789DEMO0000003',
                'preparation_time' => 5,
                'available' => true,
                'active' => true,
                'sort_order' => 1,
            ],
            [
                'sku' => 'DEMO-PDV-004',
                'name' => 'Brownie (demo)',
                'description' => 'Produto demo — pronto para venda no PDV',
                'category_id' => $catDoces->id,
                'sale_price' => 8.00,
                'cost_price' => 3.50,
                'profit_margin' => 128.57,
                'barcode' => '789DEMO0000004',
                'preparation_time' => 0,
                'available' => true,
                'active' => true,
                'sort_order' => 1,
            ],
        ];

        foreach ($demoProducts as $row) {
            $sku = $row['sku'];
            unset($row['sku']);
            Product::updateOrCreate(['sku' => $sku], $row);
        }

        Customer::firstOrCreate(
            ['document' => '52998224725'],
            [
                'name' => 'Maria Cliente Teste',
                'phone' => '(11) 98888-7777',
                'email' => 'maria.cliente.teste@example.com',
                'active' => true,
                'notes' => 'Cliente criado pelo DemoTestDataSeeder para testes no PDV.',
            ]
        );
    }
}
