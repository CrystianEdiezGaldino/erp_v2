<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\CashRegister;

class CashRegisterSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $cashRegisters = [
            [
                'name' => 'Caixa 1',
                'location' => 'Loja Principal - Frente',
                'description' => 'Caixa principal da loja, localizado na entrada',
                'active' => true,
            ],
            [
                'name' => 'Caixa 2',
                'location' => 'Loja Principal - Fundos',
                'description' => 'Caixa secundário para atendimento rápido',
                'active' => true,
            ],
            [
                'name' => 'Caixa Express',
                'location' => 'Área de Self-Service',
                'description' => 'Caixa para atendimento expresso',
                'active' => true,
            ],
        ];

        foreach ($cashRegisters as $register) {
            CashRegister::firstOrCreate(
                ['name' => $register['name']],
                $register
            );
        }
    }
}

