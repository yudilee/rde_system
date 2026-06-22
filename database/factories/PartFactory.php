<?php

namespace Database\Factories;

use App\Models\Part;
use Illuminate\Database\Eloquent\Factories\Factory;

class PartFactory extends Factory
{
    protected $model = Part::class;

    public function definition(): array
    {
        return [
            'part_number' => $this->faker->unique()->bothify('??####'),
            'description' => $this->faker->word(),
            'unit' => $this->faker->randomElement(['PCS', 'SET', 'BOX', 'LTR']),
            'location' => $this->faker->bothify('??-####'),
            'stock_qty' => $this->faker->randomFloat(2, 0, 1000),
            'avg_cost' => $this->faker->randomFloat(2, 100, 50000),
            'last_cost' => $this->faker->randomFloat(2, 100, 50000),
            'sales_price' => $this->faker->randomFloat(2, 500, 100000),
            'po_req_qty' => 0,
            'open_po_qty' => 0,
            'qty_received_mtd' => 0,
            'qty_received_ytd' => 0,
            'qty_sold_mtd' => 0,
            'qty_sold_ytd' => 0,
            'qty_return_mtd' => 0,
            'qty_return_ytd' => 0,
            'min_stock' => 0,
            'max_stock' => 0,
            'profit_percent' => 0,
            'price1' => 0,
            'price2' => 0,
            'price3' => 0,
        ];
    }
}
