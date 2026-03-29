<?php

namespace Database\Factories;

use App\Models\CashOpening;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class CashClosingFactory extends Factory
{
    public function definition(): array
    {
        return [
            'cash_opening_id' => CashOpening::factory(),
            'user_id' => User::factory(),
            'closed_at' => now(),
            'actual_amount' => $this->faker->randomFloat(2, 50, 500),
            'expected_amount' => $this->faker->randomFloat(2, 50, 500),
            'difference' => 0,
            'total_sales' => 0,
            'total_withdrawals' => 0,
            'total_deposits' => 0,
            'notes' => null,
        ];
    }
}
