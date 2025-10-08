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
        ]);

        // Criar usuário administrador padrão
        \App\Models\User::factory()->create([
            'name' => 'Administrador',
            'email' => 'admin@erp.com',
            'password' => bcrypt('admin123'),
            'active' => true,
        ]);

        // Atribuir papel de admin ao usuário criado
        $adminUser = \App\Models\User::where('email', 'admin@erp.com')->first();
        $adminRole = \App\Models\Role::where('name', 'admin')->first();
        
        if ($adminUser && $adminRole) {
            $adminUser->roles()->attach($adminRole->id, [
                'assigned_at' => now(),
                'assigned_by' => 1,
                'active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}
