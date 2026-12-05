<?php

namespace Tests\Feature;

use App\Models\Candidate;
use App\Models\ContactMessage;
use App\Models\JobVacancy;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Artisan;
use Tests\TestCase;

class AdminCmsAndRecruitmentTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_legacy_database_record_counts_and_relationships_are_preserved(): void
    {
        $this->assertSame(1, User::query()->count());
        $this->assertSame(3, Candidate::query()->count());
        $this->assertSame(1, ContactMessage::query()->count());

        $exitCode = Artisan::call('app:verify-migration');
        $this->assertSame(0, $exitCode);
    }

    public function test_admin_can_create_publish_and_delete_job_vacancy_with_jobposting_schema(): void
    {
        $admin = User::query()->where('role', 'admin')->firstOrFail();

        $this->actingAs($admin)->post('/portal/vacancies', [
            'title' => 'HVAC Technician',
            'country' => 'UAE',
            'category' => 'Engineering & Construction',
            'company_name' => 'Gulf Technical Services LLC',
            'salary' => '1800',
            'currency' => 'AED',
            'positions_count' => 10,
            'contract_period' => '2 Years',
            'description' => 'Experienced HVAC technicians required for commercial facilities in Dubai.',
            'status' => 'published',
        ])->assertRedirect(route('admin.vacancies.index'));

        $vacancy = JobVacancy::query()->where('title', 'HVAC Technician')->firstOrFail();

        $this->get('/vacancies/'.$vacancy->slug)
            ->assertStatus(200)
            ->assertSee('HVAC Technician')
            ->assertSee('JobPosting', false);

        $this->actingAs($admin)->delete('/portal/vacancies/'.$vacancy->id)
            ->assertRedirect(route('admin.vacancies.index'));

        $this->assertDatabaseMissing('job_vacancies', ['id' => $vacancy->id]);
        $this->assertDatabaseHas('activity_logs', ['action' => 'vacancy.created']);
    }

    public function test_admin_can_update_candidate_stage_and_record_history(): void
    {
        $admin = User::query()->where('role', 'admin')->firstOrFail();
        $candidate = Candidate::query()->firstOrFail();

        $this->actingAs($admin)->patch("/portal/candidates/{$candidate->id}/stage", [
            'stage' => 'Final Approval',
        ])->assertRedirect();

        $candidate->refresh();
        $this->assertSame('Final Approval', $candidate->stage);
        $this->assertSame('No', $candidate->shram_ready);

        $this->assertDatabaseHas('candidate_stage_histories', [
            'candidate_id' => $candidate->id,
            'stage' => 'Final Approval',
            'changed_by' => $admin->id,
        ]);
    }

    public function test_admin_can_manage_pages_and_settings(): void
    {
        $admin = User::query()->where('role', 'admin')->firstOrFail();

        $this->actingAs($admin)->post('/portal/pages', [
            'title' => 'Ethical Recruitment Policy',
            'subtitle' => 'Our commitment to zero hidden fees',
            'content' => '<p>We uphold Nepal Foreign Employment regulations strictly.</p>',
            'meta_title' => 'Ethical Recruitment | Pashupati HR',
            'meta_description' => 'Ethical recruitment standards.',
            'is_published' => '1',
        ])->assertRedirect(route('admin.pages.index'));

        $this->get('/pages/ethical-recruitment-policy')
            ->assertStatus(200)
            ->assertSee('Ethical Recruitment Policy');
    }

    public function test_admin_dashboard_and_csv_export_work(): void
    {
        $admin = User::query()->where('role', 'admin')->firstOrFail();

        $this->actingAs($admin)->get('/portal/dashboard')
            ->assertStatus(200)
            ->assertSee('Total Enquiries')
            ->assertSee('Job Demands');

        $csv = $this->actingAs($admin)->get('/portal/candidates/export');
        $csv->assertStatus(200);
        $csv->assertHeader('Content-Type', 'text/csv; charset=UTF-8');
    }
}
