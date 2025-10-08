<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Category;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            [
                'name' => 'Bebidas',
                'description' => 'Bebidas quentes e frias',
                'active' => true,
                'sort_order' => 1,
            ],
            [
                'name' => 'Lanches',
                'description' => 'Sanduíches, hambúrgueres e lanches diversos',
                'active' => true,
                'sort_order' => 2,
            ],
            [
                'name' => 'Doces',
                'description' => 'Sobremesas, bolos e doces em geral',
                'active' => true,
                'sort_order' => 3,
            ],
            [
                'name' => 'Salgados',
                'description' => 'Coxinhas, pastéis e salgados fritos/assados',
                'active' => true,
                'sort_order' => 4,
            ],
            [
                'name' => 'Pizzas',
                'description' => 'Pizzas doces e salgadas',
                'active' => true,
                'sort_order' => 5,
            ],
            [
                'name' => 'Pratos Executivos',
                'description' => 'Refeições completas e pratos do dia',
                'active' => true,
                'sort_order' => 6,
            ],
            [
                'name' => 'Saladas',
                'description' => 'Saladas e pratos vegetarianos',
                'active' => true,
                'sort_order' => 7,
            ],
            [
                'name' => 'Açaí',
                'description' => 'Açaí e vitaminas',
                'active' => true,
                'sort_order' => 8,
            ],
        ];

        foreach ($categories as $category) {
            Category::create($category);
        }
    }
}
