<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Enums\ApplicationStatus;

class JobApplicationFactory extends Factory
{
    public function definition(): array
    {
        return [
            'user_id' => \App\Models\User::factory(),
            'company_id' => \App\Models\Company::factory(),
            'job_title' => fake()->jobTitle(),
            'status' => ApplicationStatus::APPLIED->value,
        ];
    }
}
