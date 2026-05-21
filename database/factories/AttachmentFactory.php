<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class AttachmentFactory extends Factory
{
    public function definition(): array
    {
        return [
            'job_application_id' => \App\Models\JobApplication::factory(),
            'file_path' => fake()->filePath(),
            'file_type' => fake()->mimeType(),
            'original_name' => fake()->word() . '.pdf',
        ];
    }
}
