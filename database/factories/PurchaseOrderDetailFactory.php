<?php

namespace Database\Factories;

use App\Models\PurchaseOrderDetail;
use Illuminate\Database\Eloquent\Factories\Factory;

class PurchaseOrderDetailFactory extends Factory
{
    protected $model = PurchaseOrderDetail::class;

    public function definition(): array
    {
        return [
            'purchase_order_header_id' => \App\Models\PurchaseOrderHeader::factory(),
            'part_number' => \App\Models\Part::factory(),
            'description' => $this->faker->word(),
            'quantity' => $this->faker->randomFloat(2, 1, 100),
            'unit_price' => $this->faker->randomFloat(2, 100, 50000),
            'discount_percent' => $this->faker->optional(0.3)->randomFloat(2, 0, 20),
        ];
    }
}
