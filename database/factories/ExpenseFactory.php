<?php

namespace Database\Factories;

use App\Models\Expense;
use App\Models\ExpenseCategory;
use App\Models\Employee;
use Illuminate\Support\Str;
use Illuminate\Database\Eloquent\Factories\Factory;

class ExpenseFactory extends Factory
{
    protected $model = Expense::class;

    public function definition()
    {
        return [
            'category_id'  => ExpenseCategory::factory(),
            'employee_id'  => Employee::factory(), // The employee who submitted/incurred the expense

            'amount'       => $this->faker->randomFloat(2, 50, 5000), // Range: 50.00 to 5000.00

            // Generate an expense date from sometime within the last year
            'expense_date' => $this->faker->dateTimeBetween('-1 year', 'now')->format('Y-m-d'),

            'details'      => $this->faker->sentence(6), // e.g., "Purchased new bed sheets for floor 3"

            // Fake receipt image
            'attachment'   => 'https://picsum.photos/seed/' . Str::random(5) . '/600/800',
        ];
    }
}
