<?php

namespace Database\Factories;

use App\Models\Contract;
use Illuminate\Database\Eloquent\Factories\Factory;

class ContractFactory extends Factory
{
    protected $model = Contract::class;

    public function definition(): array
    {
        return [
            'contract_number' => $this->faker->unique()->bothify('CTR###'),
            'contract_name' => $this->faker->sentence(3),
            'contract_date' => $this->faker->date(),
            'sales_amount' => $this->faker->randomFloat(2, 100000, 10000000),
            'status' => $this->faker->randomElement(['0', '1', '9']),
        ];
    }
}
