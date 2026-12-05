<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class SecurityAndRbacTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_guests_cannot_access_protected_portals_and_legacy_admin_paths_are_hidden(): void
    {
        $this->get('/portal/dashboard')->assertRedirect('/login');
        $this->get('/portal/candidates')->assertRedirect('/login');
        $this->get('/portal/staff-dashboard')->assertRedirect('/login');
        $this->get('/portal/agent-dashboard')->assertRedirect('/login');
        $this->get('/portal/settings')->assertRedirect('/login');
        $this->get('/portal/users')->assertRedirect('/login');
        $this->get('/portal/permissions')->assertRedirect('/login');

        // Hidden paths check: old /admin paths must not expose the portal
        $this->get('/admin/dashboard')->assertStatus(404);
        $this->get('/admin/users')->assertStatus(404);
    }

    public function test_role_based_access_control_enforces_strict_boundaries(): void
    {
        $staff = User::query()->create([
            'name' => 'Test Staff',
            'email' => 'teststaff@pashupatihr.com',
            'phone' => '9800002222',
            'password' => Hash::make('StrongPass123!'),
            'role' => 'staff',
            'status' => 'active',
        ]);
        $agent = User::query()->create([
            'name' => 'Test Agent',
            'email' => 'testagent@pashupatihr.com',
            'phone' => '9800003333',
            'password' => Hash::make('StrongPass123!'),
            'role' => 'agent',
            'status' => 'active',
        ]);

        // Agent cannot access admin or staff areas
        $this->actingAs($agent)->get('/portal/dashboard')->assertStatus(403);
        $this->actingAs($agent)->get('/portal/candidates')->assertStatus(403);
        $this->actingAs($agent)->get('/portal/staff-dashboard')->assertStatus(403);
        $this->actingAs($agent)->get('/portal/agent-dashboard')->assertStatus(200);

        // Staff can access staff dashboard & candidates, but not admin-only CMS/users/finance
        $this->actingAs($staff)->get('/portal/staff-dashboard')->assertStatus(200);
        $this->actingAs($staff)->get('/portal/candidates')->assertStatus(200);
        $this->actingAs($staff)->get('/portal/dashboard')->assertStatus(403);
        $this->actingAs($staff)->get('/portal/users')->assertStatus(403);
        $this->actingAs($staff)->get('/portal/settings')->assertStatus(403);
    }

    public function test_inactive_user_cannot_authenticate_and_agents_require_valid_password(): void
    {
        $agent = User::query()->create([
            'name' => 'Auth Test Agent',
            'email' => 'authtestagent@pashupatihr.com',
            'phone' => '9800004444',
            'password' => Hash::make('StrongPass123!'),
            'role' => 'agent',
            'status' => 'active',
        ]);

        // Passwordless login must be rejected
        $this->post('/login', [
            'login_id' => $agent->email,
            'password' => '',
        ])->assertSessionHasErrors('password');

        // Wrong password must fail
        $this->post('/login', [
            'login_id' => $agent->email,
            'password' => 'wrong-password',
        ])->assertSessionHasErrors('login_id');

        // Inactive user cannot login even with correct password
        $inactive = User::query()->create([
            'name' => 'Disabled User',
            'email' => 'disabled@pashupatihr.com',
            'phone' => '9800001111',
            'password' => Hash::make('StrongPass123!'),
            'role' => 'staff',
            'status' => 'inactive',
        ]);

        $this->post('/login', [
            'login_id' => $inactive->email,
            'password' => 'StrongPass123!',
        ])->assertSessionHasErrors('login_id');
    }

    public function test_login_is_rate_limited_after_five_failed_attempts(): void
    {
        for ($i = 0; $i < 5; $i++) {
            $this->post('/login', [
                'login_id' => 'ayush@pashupatihr.com',
                'password' => 'wrongpass',
            ]);
        }

        $response = $this->post('/login', [
            'login_id' => 'ayush@pashupatihr.com',
            'password' => 'wrongpass',
        ]);

        $response->assertStatus(429);
    }

    public function test_executable_php_file_upload_is_rejected(): void
    {
        $admin = User::query()->where('role', 'admin')->firstOrFail();

        $maliciousFile = UploadedFile::fake()->create('shell.php', 10, 'application/x-php');

        $this->actingAs($admin)->post('/portal/gallery', [
            'title' => 'Malicious Attempt',
            'category' => 'team',
            'image' => $maliciousFile,
        ])->assertSessionHasErrors('image');
    }

    public function test_security_headers_are_present_on_responses(): void
    {
        $response = $this->get('/');
        $response->assertHeader('X-Content-Type-Options', 'nosniff');
        $response->assertHeader('X-Frame-Options', 'SAMEORIGIN');
        $response->assertHeader('Referrer-Policy', 'strict-origin-when-cross-origin');
    }
}
