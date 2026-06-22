<?php

namespace Database\Factories;

use App\Models\PurchaseOrderHeader;
use Illuminate\Database\Eloquent\Factories\Factory;

class PurchaseOrderHeaderFactory extends Factory
{
    protected $model = PurchaseOrderHeader::class;

    public function definition(): array
    {
        return [
            'voucher_number' => $this->faker->unique()->bothify('PO####'),
            'voucher_date' => $this->faker->date(),
            'vendor_code' => \App\Models\Vendor::factory(),
            'notes' => $this->faker->sentence(),
        ];
    }
}
