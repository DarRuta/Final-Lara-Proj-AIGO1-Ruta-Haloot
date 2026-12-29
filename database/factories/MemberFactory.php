<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class MemberFactory extends Factory
{
    public function definition(): array
    {
        return [
            'student_id' => fake()->unique()->numerify('2025-####'),
            'full_name' => fake()->name(),
            'email' => fake()->unique()->safeEmail(),
            'course' => 'BSIT',
            'year_level' => fake()->numberBetween(1, 4),
            'position' => 'Member',
            'status' => 'Active',
        ];
    }
}