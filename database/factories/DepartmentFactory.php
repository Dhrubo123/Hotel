<?php

namespace Database\Factories;

use App\Models\Department;
use Illuminate\Database\Eloquent\Factories\Factory;

class DepartmentFactory extends Factory
{
    public function definition()
    {
        static $index = 0;

        $departments = [
            'Front Desk & Concierge',
            'Housekeeping',
            'Food & Beverage',
            'Maintenance & Engineering',
            'Security',
            'Sales & Marketing',
            'Human Resources',
            'Accounting & Finance'
        ];

        return [
            'name' => $departments[$index++ % count($departments)],
        ];
    }
}
