<?php

namespace Database\Factories;

use App\Models\StockTake;
use Illuminate\Database\Eloquent\Factories\Factory;

class StockTakeFactory extends Factory
{
    protected $model = StockTake::class;

    public function definition(): array
    {
        $system = $this->faker->randomFloat(2, 0, 500);

        return [
            'part_number' => \App\Models\Part::factory(),
            'system_qty' => $system,
            'physical_qty' => $system + $this->faker->randomFloat(2, -10, 10),
            'stock_date' => $this->faker->date(),
        ];
    }
}
