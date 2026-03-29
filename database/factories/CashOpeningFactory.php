<?php

namespace Database\Factories;

use App\Models\CashRegister;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class CashOpeningFactory extends Factory
{
    public function definition(): array
    {
        return [
            'cash_register_id' => CashRegister::factory(),
            'user_id' => User::factory(),
            'initial_amount' => $this->faker->randomFloat(2, 50, 500),
            'opened_at' => now(),
            'notes' => null,
        ];
    }
}
