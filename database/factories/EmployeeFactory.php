<?php

namespace Database\Factories;

use App\Models\Employee;
use Illuminate\Database\Eloquent\Factories\Factory;

class EmployeeFactory extends Factory
{
    protected $model = Employee::class;

    public function definition(): array
    {
        return [
            'employee_code' => $this->faker->unique()->bothify('EMP####'),
            'name' => $this->faker->name(),
            'job_title' => $this->faker->jobTitle(),
        ];
    }
}
