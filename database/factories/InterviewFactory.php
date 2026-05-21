<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Enums\InterviewType;

class InterviewFactory extends Factory
{
    public function definition(): array
    {
        return [
            'job_application_id' => \App\Models\JobApplication::factory(),
            'type' => InterviewType::HR->value,
            'scheduled_at' => fake()->dateTimeBetween('now', '+1 month'),
        ];
    }
}
