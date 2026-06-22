<?php

namespace Database\Factories;

use App\Models\PurchaseRequisition;
use Illuminate\Database\Eloquent\Factories\Factory;

class PurchaseRequisitionFactory extends Factory
{
    protected $model = PurchaseRequisition::class;

    public function definition(): array
    {
        return [
            'voucher_number' => $this->faker->unique()->bothify('PR####'),
            'voucher_date' => $this->faker->date(),
            'part_number' => \App\Models\Part::factory(),
            'quantity' => $this->faker->randomFloat(2, 1, 100),
        ];
    }
}
