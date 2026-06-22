<?php

namespace Database\Factories;

use App\Models\Customer;
use Illuminate\Database\Eloquent\Factories\Factory;

class CustomerFactory extends Factory
{
    protected $model = Customer::class;

    public function definition(): array
    {
        return [
            'customer_code' => $this->faker->unique()->bothify('CUST####'),
            'name1' => $this->faker->company(),
            'address1_line1' => $this->faker->streetAddress(),
            'city1' => $this->faker->city(),
            'phone' => $this->faker->phoneNumber(),
        ];
    }
}
