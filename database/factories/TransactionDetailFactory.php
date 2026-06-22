<?php

namespace Database\Factories;

use App\Models\TransactionDetail;
use Illuminate\Database\Eloquent\Factories\Factory;

class TransactionDetailFactory extends Factory
{
    protected $model = TransactionDetail::class;

    public function definition(): array
    {
        $types = ['00', '10', '11', '20', '21', '22', '09', '18', '19'];

        return [
            'transaction_type2' => $this->faker->randomElement($types),
            'voucher_number' => $this->faker->unique()->bothify('TRX####'),
            'voucher_date' => $this->faker->date(),
            'part_number' => \App\Models\Part::factory(),
            'quantity' => $this->faker->randomFloat(2, 1, 100),
            'unit_price' => $this->faker->randomFloat(2, 100, 50000),
        ];
    }
}
