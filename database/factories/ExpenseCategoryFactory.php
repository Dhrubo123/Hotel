<?php

namespace Database\Factories;

use App\Models\ExpenseCategory;
use Illuminate\Database\Eloquent\Factories\Factory;

class ExpenseCategoryFactory extends Factory
{
    protected $model = ExpenseCategory::class;

    public function definition()
    {
        // Hotel specific expense categories
        $categories = [
            'Room Amenities & Toiletries',
            'Laundry & Linens',
            'Kitchen Food & Beverages',
            'Cleaning Supplies',
            'Plumbing & Electrical Maintenance',
            'Pest Control',
            'Electricity & Water Utilities',
            'Staff Transportation',
            'Guest Welcome Gifts'
        ];

        return [
            'name' => $this->faker->unique()->randomElement($categories),
        ];
    }
}
