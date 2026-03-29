<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class PaymentMethodFactory extends Factory
{
    public function definition(): array
    {
        return [
            'name' => $this->faker->unique()->word(),
            'display_name' => 'Dinheiro',
            'description' => null,
            'requires_change' => true,
            'requires_authorization' => false,
            'fee_percentage' => 0,
            'fee_fixed' => 0,
            'active' => true,
            'sort_order' => 1,
        ];
    }

    public function credit(): static
    {
        return $this->state([
            'name' => $this->faker->unique()->word(),
            'display_name' => 'Cartão de Crédito',
            'requires_change' => false,
            'requires_authorization' => true,
            'fee_percentage' => 2.50,
        ]);
    }
}
