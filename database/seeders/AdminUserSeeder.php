<?php

namespace Database\Seeders;

use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        $adminRole = Role::where('name', 'admin')->first();
        if (! $adminRole) {
            $this->command?->warn('Papel "admin" não encontrado. Execute RoleSeeder antes (ex.: php artisan db:seed).');

            return;
        }

        $user = User::firstOrCreate(
            ['email' => 'admin@erp.com'],
            [
                'name' => 'Administrador',
                'password' => Hash::make('admin123'),
                'active' => true,
            ]
        );

        if (! $user->roles()->where('roles.id', $adminRole->id)->exists()) {
            $user->roles()->attach($adminRole->id, [
                'assigned_at' => now(),
                'assigned_by' => $user->id,
                'active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}
