<?php

namespace Database\Factories;

use App\Models\JobOrder;
use Illuminate\Database\Eloquent\Factories\Factory;

class JobOrderFactory extends Factory
{
    protected $model = JobOrder::class;

    public function definition(): array
    {
        return [
            'job_number' => $this->faker->unique()->numerify('JO###'),
            'job_type' => $this->faker->randomElement(['1', '2', '3']),
            'job_date' => $this->faker->date(),
            'units' => $this->faker->numberBetween(1, 10),
            'status' => $this->faker->randomElement(['0', '1', '9']),
        ];
    }
}
