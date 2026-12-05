<?php

namespace Tests\Feature;

use App\Models\ContactMessage;
use App\Models\OfficeRentDue;
use App\Models\Service;
use App\Models\StaffPayrollDue;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AllPortalsAndAssetsTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_all_local_images_and_documents_on_public_pages_exist_on_disk(): void
    {
        $pages = ['/', '/about-us', '/vision-and-mission', '/message-from-board', '/management-team', '/services', '/countries', '/sectors', '/gallery', '/documents', '/privacy-policy'];

        foreach ($pages as $url) {
            $html = $this->get($url)->assertStatus(200)->getContent();

            preg_match_all('/(?:src|href)="https?:\/\/localhost(?::\d+)?(\/(?:images|files\/documents|uploads|build)\/[^"]+)"/', $html, $matches);
            foreach ($matches[1] ?? [] as $path) {
                $decoded = urldecode($path);
                $fullPath = public_path(ltrim($decoded, '/'));
                $this->assertFileExists($fullPath, "Missing asset [{$decoded}] referenced on {$url}");
            }
        }
    }

    public function test_all_admin_staff_and_agent_routes_render_cleanly(): void
    {
        $admin = User::query()->where('role', 'admin')->firstOrFail();
        $staff = User::query()->create([
            'name' => 'Portal Test Staff',
            'email' => 'portalstaff@pashupatihr.com',
            'phone' => '9800005555',
            'password' => Hash::make('StrongPass123!'),
            'role' => 'staff',
            'status' => 'active',
        ]);
        $agent = User::query()->create([
            'name' => 'Portal Test Agent',
            'email' => 'portalagent@pashupatihr.com',
            'phone' => '9800006666',
            'password' => Hash::make('StrongPass123!'),
            'role' => 'agent',
            'status' => 'active',
        ]);

        $adminGetRoutes = [
            '/portal/dashboard',
            '/portal/profile',
            '/portal/permissions',
            '/portal/candidates',
            '/portal/candidates/create',
            '/portal/flight-docs',
            '/portal/deployments',
            '/portal/pages',
            '/portal/pages/create',
            '/portal/vacancies',
            '/portal/vacancies/create',
            '/portal/services',
            '/portal/services/create',
            '/portal/countries',
            '/portal/countries/create',
            '/portal/sectors',
            '/portal/sectors/create',
            '/portal/leadership',
            '/portal/leadership/create',
            '/portal/gallery',
            '/portal/gallery/create',
            '/portal/documents',
            '/portal/documents/create',
            '/portal/contacts',
            '/portal/users',
            '/portal/users/create',
            '/portal/rent',
            '/portal/payroll',
            '/portal/settings',
            '/portal/activity-logs',
        ];

        foreach ($adminGetRoutes as $uri) {
            $this->actingAs($admin)->get($uri)->assertStatus(200);
        }

        $this->actingAs($staff)->get('/portal/staff-dashboard')->assertStatus(200);
        $this->actingAs($staff)->get('/portal/candidates')->assertStatus(200);
        $this->actingAs($agent)->get('/portal/agent-dashboard')->assertStatus(200);
    }

    public function test_admin_crud_flows_for_services_leadership_gallery_contacts_users_and_finance(): void
    {
        Storage::fake('public');
        $admin = User::query()->where('role', 'admin')->firstOrFail();

        // Service create
        $this->actingAs($admin)->post('/portal/services', [
            'title' => 'Executive Search',
            'short_description' => 'Targeted executive headhunting.',
            'is_published' => '1',
        ])->assertRedirect(route('admin.services.index'));
        $this->assertDatabaseHas('services', ['title' => 'Executive Search']);

        // Leadership create
        $this->actingAs($admin)->post('/portal/leadership', [
            'name' => 'Test Director',
            'designation' => 'Operations Director',
            'role_group' => 'management',
            'is_published' => '1',
        ])->assertRedirect(route('admin.leadership.index'));
        $this->assertDatabaseHas('leadership_members', ['name' => 'Test Director']);

        // Gallery upload (valid PNG)
        $this->actingAs($admin)->post('/portal/gallery', [
            'title' => 'Orientation Session',
            'category' => 'events',
            'image' => UploadedFile::fake()->image('orientation.png', 800, 600),
            'is_published' => '1',
        ])->assertRedirect(route('admin.gallery.index'));
        $this->assertDatabaseHas('gallery_items', ['title' => 'Orientation Session']);

        // Contact status update
        $msg = ContactMessage::query()->firstOrFail();
        $this->actingAs($admin)->patch("/portal/contacts/{$msg->id}/status", ['status' => 'replied'])->assertRedirect();
        $this->assertDatabaseHas('contact_messages', ['id' => $msg->id, 'status' => 'replied']);

        // Rent add + mark paid
        $this->actingAs($admin)->post('/portal/rent', ['month' => 9, 'year' => 2025, 'amount' => 70000])->assertRedirect();
        $rent = OfficeRentDue::query()->where('rent_month', 9)->firstOrFail();
        $this->actingAs($admin)->patch("/portal/rent/{$rent->id}/paid", ['amount' => 70000])->assertRedirect();
        $this->assertDatabaseHas('office_rent_dues', ['id' => $rent->id, 'status' => 'paid']);

        // Payroll add + mark paid
        $staff = User::query()->create([
            'name' => 'Payroll Test Staff',
            'email' => 'payrollstaff@pashupatihr.com',
            'phone' => '9800007777',
            'password' => Hash::make('StrongPass123!'),
            'role' => 'staff',
            'status' => 'active',
        ]);
        $this->actingAs($admin)->post('/portal/payroll', ['staff_id' => $staff->id, 'month' => 9, 'year' => 2025, 'amount' => 20000])->assertRedirect();
        $payroll = StaffPayrollDue::query()->where('salary_month', 9)->firstOrFail();
        $this->actingAs($admin)->patch("/portal/payroll/{$payroll->id}/paid", ['amount' => 20000])->assertRedirect();
        $this->assertDatabaseHas('staff_payroll_dues', ['id' => $payroll->id, 'status' => 'paid']);

        // User create & password reset
        $this->actingAs($admin)->post('/portal/users', [
            'name' => 'New Agent',
            'email' => 'newagent@pashupatihr.com',
            'phone' => '9811112222',
            'role' => 'agent',
            'status' => 'active',
            'password' => 'SecurePass99!',
            'password_confirmation' => 'SecurePass99!',
        ])->assertRedirect(route('admin.users.index'));
        $newUser = User::query()->where('email', 'newagent@pashupatihr.com')->firstOrFail();
        $this->actingAs($admin)->post("/portal/users/{$newUser->id}/reset-password")->assertSessionHas('generated_pin');
    }

    public function test_homepage_and_admin_dashboard_have_no_n_plus_one_queries(): void
    {
        DB::enableQueryLog();
        $this->get('/')->assertStatus(200);
        $homeQueries = DB::getQueryLog();
        DB::flushQueryLog();
        $this->assertLessThanOrEqual(15, count($homeQueries), 'Expected <= 15 queries on homepage.');

        $admin = User::query()->where('role', 'admin')->firstOrFail();
        $this->actingAs($admin)->get('/portal/dashboard')->assertStatus(200);
        $adminQueries = DB::getQueryLog();
        DB::disableQueryLog();
        $this->assertLessThanOrEqual(25, count($adminQueries), 'Expected <= 25 queries on admin dashboard.');
    }
}
