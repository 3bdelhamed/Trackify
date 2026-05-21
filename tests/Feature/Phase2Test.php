<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class Phase2Test extends TestCase
{
    use RefreshDatabase;

    public function test_can_render_companies_resource()
    {
        $user = User::factory()->create();
        $this->actingAs($user)->get('/admin/companies')->assertSuccessful();
    }

    public function test_can_render_job_applications_resource()
    {
        $user = User::factory()->create();
        $this->actingAs($user)->get('/admin/job-applications')->assertSuccessful();
    }
}
