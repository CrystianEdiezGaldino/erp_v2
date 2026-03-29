<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class CashRegisterFactory extends Factory
{
    public function definition(): array
    {
        return [
            'name' => 'Caixa ' . $this->faker->numberBetween(1, 10),
            'location' => $this->faker->randomElement(['Balcão', 'Drive-through', 'Mesa 1']),
            'description' => null,
            'active' => true,
        ];
    }
}
