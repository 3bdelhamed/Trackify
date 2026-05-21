<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class CompanyFactory extends Factory
{
    public function definition(): array
    {
        return [
            'user_id' => \App\Models\User::factory(),
            'name' => fake()->company(),
            'industry' => fake()->word(),
            'website' => fake()->url(),
            'location' => fake()->city(),
        ];
    }
}
