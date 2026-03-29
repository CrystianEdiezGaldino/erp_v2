<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Executar seeders na ordem correta
        $this->call([
            RoleSeeder::class,
            PermissionSeeder::class,
            RolePermissionSeeder::class,
            PaymentMethodSeeder::class,
            CashRegisterSeeder::class,
            CategorySeeder::class,
            SupplierSeeder::class,
            IngredientSeeder::class,
            ProductSeeder::class,
            AdminUserSeeder::class,
            DemoTestDataSeeder::class,
        ]);
    }
}
