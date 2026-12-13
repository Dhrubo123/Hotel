<?php

namespace Database\Factories;

use App\Models\Employee;
use App\Models\Department;
use Illuminate\Support\Str;
use Illuminate\Database\Eloquent\Factories\Factory;

class EmployeeFactory extends Factory
{
    protected $model = Employee::class;

    public function definition()
    {
        return [
            'department_id' => Department::factory(),
            'name'          => $this->faker->name(),
            'mobile'        => $this->faker->phoneNumber(),

            // Standard UAE Emirates ID format: 784-YYYY-XXXXXXX-X
            'emirates_id'   => $this->faker->numerify('784-####-#######-#'),

            // Using Picsum for reliable fake avatar images
            'image'         => 'https://picsum.photos/seed/' . Str::random(5) . '/200/200',

            'salary'        => $this->faker->randomFloat(2, 2000, 15000),

            // 90% chance of being active (1)
            'status'        => $this->faker->boolean(90) ? 1 : 0,
        ];
    }
}
