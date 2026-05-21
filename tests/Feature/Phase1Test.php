<?php

namespace Tests\Feature;

use App\Models\Attachment;
use App\Models\Company;
use App\Models\Interview;
use App\Models\JobApplication;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class Phase1Test extends TestCase
{
    use RefreshDatabase;

    public function test_can_create_user_with_companies_and_applications()
    {
        $user = User::factory()->create();

        $company = Company::factory()->create([
            'user_id' => $user->id,
            'name' => 'Tech Corp',
        ]);

        $this->assertEquals(1, $user->companies()->count());
        $this->assertEquals('Tech Corp', $user->companies->first()->name);

        $application = JobApplication::factory()->create([
            'user_id' => $user->id,
            'company_id' => $company->id,
            'job_title' => 'Software Engineer',
            'status' => 'applied',
        ]);

        $this->assertEquals(1, $user->jobApplications()->count());
        $this->assertEquals(1, $company->jobApplications()->count());
        $this->assertEquals('Software Engineer', $application->job_title);
        $this->assertEquals('applied', $application->status->value);
    }

    public function test_can_create_application_with_interviews_and_attachments()
    {
        $user = User::factory()->create();
        
        $application = JobApplication::factory()->create([
            'user_id' => $user->id,
            'job_title' => 'Backend Developer',
            'status' => 'technical_interview',
        ]);

        $interview = Interview::factory()->create([
            'job_application_id' => $application->id,
            'type' => 'technical',
        ]);

        $attachment = Attachment::factory()->create([
            'job_application_id' => $application->id,
            'file_path' => 'cvs/my_cv.pdf',
        ]);

        $this->assertEquals(1, $application->interviews()->count());
        $this->assertEquals('technical', $application->interviews->first()->type->value);

        $this->assertEquals(1, $application->attachments()->count());
        $this->assertEquals('cvs/my_cv.pdf', $application->attachments->first()->file_path);
    }
}
