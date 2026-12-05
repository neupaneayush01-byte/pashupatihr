<?php

namespace Tests\Feature;

use App\Mail\LoginVerificationCodeMail;
use App\Models\Candidate;
use App\Models\Country;
use App\Models\JobVacancy;
use App\Models\OfficeRentDue;
use App\Models\Page;
use App\Models\Sector;
use App\Models\SiteSetting;
use App\Models\StaffPayrollDue;
use App\Models\User;
use App\Services\HtmlSanitizer;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PortalSecurityPermissionsDossierTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_sole_owner_is_cao_ayushneupane_and_legacy_users_are_removed(): void
    {
        $this->assertSame(1, User::query()->count());
        $owner = User::query()->firstOrFail();

        $this->assertSame('cao.ayushneupane@gmail.com', $owner->email);
        $this->assertTrue($owner->isOwner());
        $this->assertSame('admin', $owner->role);
        $this->assertDatabaseMissing('users', ['email' => 'ayush@pashupatihr.com']);
    }

    public function test_login_dispatches_email_otp_sets_remember_cookie_and_reprompts_after_inactivity(): void
    {
        Mail::fake();

        $owner = User::query()->where('email', 'cao.ayushneupane@gmail.com')->firstOrFail();
        $owner->update(['password' => Hash::make('PhrAdmin#1077')]);

        // First login without trusted device cookie triggers Email OTP
        $loginResponse = $this->post('/login', [
            'login_id' => $owner->email,
            'password' => 'PhrAdmin#1077',
            'remember' => '1',
        ]);
        $loginResponse->assertRedirect(route('login.otp'));
        $this->assertGuest();

        $capturedCode = null;
        Mail::assertSent(LoginVerificationCodeMail::class, function (LoginVerificationCodeMail $mail) use ($owner, &$capturedCode): bool {
            $capturedCode = $mail->code;

            return $mail->hasTo($owner->email) && strlen($mail->code) === 6;
        });
        $this->assertNotNull($capturedCode);

        // In non-local (testing) env, OTP preview is not exposed on the page
        $this->get('/verify-otp')->assertStatus(200)->assertDontSee($capturedCode);

        // Wrong OTP fails
        $this->post('/verify-otp', ['code' => '000000'])->assertSessionHasErrors('code');

        // Correct OTP completes login and queues phr_trusted_device cookie
        $verifyResponse = $this->post('/verify-otp', ['code' => $capturedCode]);
        $verifyResponse->assertRedirect(route('admin.dashboard'));
        $verifyResponse->assertCookie('phr_trusted_device');
        $this->assertAuthenticatedAs($owner);

        // Extract trusted cookie value, logout, and verify remembered login skips OTP
        $trustedCookie = collect($verifyResponse->headers->getCookies())
            ->first(fn ($c) => $c->getName() === 'phr_trusted_device')
            ?->getValue();
        $this->assertNotEmpty($trustedCookie);

        $this->post('/logout')->assertRedirect(route('login'));

        $rememberedLogin = $this->withUnencryptedCookie('phr_trusted_device', $trustedCookie)
            ->post('/login', [
                'login_id' => $owner->email,
                'password' => 'PhrAdmin#1077',
                'remember' => '1',
            ]);
        $rememberedLogin->assertRedirect(route('admin.dashboard'));

        // Simulate 45 days inactivity -> OTP must be sent again even with cookie
        $this->post('/logout');
        $owner->forceFill(['last_verified_at' => now()->subDays(45)])->save();

        $staleLogin = $this->withUnencryptedCookie('phr_trusted_device', $trustedCookie)
            ->post('/login', [
                'login_id' => $owner->email,
                'password' => 'PhrAdmin#1077',
                'remember' => '1',
            ]);
        $staleLogin->assertRedirect(route('login.otp'));
    }

    public function test_newly_created_user_must_change_password_on_first_login(): void
    {
        $owner = User::query()->where('is_owner', true)->firstOrFail();
        $owner->update(['password' => Hash::make('PhrAdmin#1077')]);

        $this->actingAs($owner)->post('/portal/users', [
            'name' => 'Recruiter One',
            'email' => 'recruiter1@pashupatihr.com',
            'phone' => '9841009999',
            'role' => 'staff',
            'status' => 'active',
            'password' => 'TempPass#1234',
            'password_confirmation' => 'TempPass#1234',
        ])->assertRedirect(route('admin.users.index'));

        $staff = User::query()->where('email', 'recruiter1@pashupatihr.com')->firstOrFail();
        $this->assertTrue($staff->must_change_password);

        // While must_change_password is true, staff is redirected to mandatory password change page
        $this->actingAs($staff)->get('/portal/staff-dashboard')
            ->assertRedirect(route('portal.password.force'));

        // Updating password clears must_change_password and redirects to dashboard
        $this->actingAs($staff)->post('/portal/force-password-change', [
            'password' => 'BrandNewPass#5678',
            'password_confirmation' => 'BrandNewPass#5678',
        ])->assertRedirect(route('staff.dashboard'));

        $staff->refresh();
        $this->assertFalse($staff->must_change_password);
        $this->actingAs($staff)->get('/portal/staff-dashboard')->assertStatus(200);
    }

    public function test_owner_permissions_manager_controls_module_access_and_create_agents_only(): void
    {
        $owner = User::query()->where('is_owner', true)->firstOrFail();
        $owner->update(['password' => Hash::make('PhrAdmin#1077')]);

        $staff = User::query()->create([
            'name' => 'Permissioned Staff',
            'email' => 'permstaff@pashupatihr.com',
            'phone' => '9800112233',
            'password' => Hash::make('StrongPass#123'),
            'role' => 'staff',
            'status' => 'active',
            'must_change_password' => false,
        ]);

        // Non-owners cannot open permissions manager
        $this->actingAs($staff)->get('/portal/permissions')->assertStatus(403);

        // Owner grants staff cms_customizer + create_agents_only + candidates
        $this->actingAs($owner)->patch('/portal/permissions', [
            'permissions' => [
                $staff->id => [
                    'candidates' => '1',
                    'cms_customizer' => '1',
                    'create_agents_only' => '1',
                ],
            ],
        ])->assertRedirect();

        $staff->refresh();
        $this->actingAs($staff)->get('/portal/settings')->assertStatus(200);
        $this->actingAs($staff)->get('/portal/payroll')->assertStatus(403);

        // Staff with create_agents_only can create agents, even if submitting role=admin it downgrades/restricts to agent
        $this->actingAs($staff)->post('/portal/users', [
            'name' => 'Sub Agent Created By Staff',
            'email' => 'subagent1@pashupatihr.com',
            'phone' => '9800119988',
            'role' => 'admin',
            'status' => 'active',
            'password' => 'AgentPass#1234',
            'password_confirmation' => 'AgentPass#1234',
        ])->assertRedirect(route('admin.users.index'));

        $created = User::query()->where('email', 'subagent1@pashupatihr.com')->firstOrFail();
        $this->assertSame('agent', $created->role);
        $this->assertNotNull($created->agent_pin);
        $this->assertFalse($created->must_change_password);
    }

    public function test_candidate_8_doc_private_dossier_shram_clearance_pdf_and_csv_import(): void
    {
        Storage::fake('local');
        $owner = User::query()->where('is_owner', true)->firstOrFail();
        $owner->update(['password' => Hash::make('PhrAdmin#1077')]);

        $shramFile = UploadedFile::fake()->create('shram-clearance.pdf', 120, 'application/pdf');
        $passportFile = UploadedFile::fake()->image('passport-copy.jpg', 600, 600);

        $this->actingAs($owner)->post('/portal/candidates', [
            'user_id' => $owner->id,
            'full_name' => 'Bikash Gurung',
            'passport_no' => 'PA998877',
            'mofa_no' => 'E-445566',
            'country' => 'Saudi Arabia',
            'job_title' => 'Heavy Driver',
            'stage' => 'Approved',
            'shram_ready' => 'Yes',
            'dossier' => [
                'shram' => $shramFile,
                'passport_copy' => $passportFile,
            ],
        ])->assertRedirect();

        $candidate = Candidate::query()->where('passport_no', 'PA998877')->firstOrFail();
        $this->assertTrue($candidate->hasDossierFile('shram'));
        $this->assertTrue($candidate->hasDossierFile('passport_copy'));
        Storage::disk('local')->assertExists($candidate->dossier_files['shram']['path']);

        // Private dossier download works for authorized user, returns 404/302 for guests
        $this->actingAs($owner)
            ->get(route('admin.candidates.dossier.download', [$candidate, 'shram']))
            ->assertStatus(200);

        // Clearance PDF opens the exact branded Dossier Bundle for printing/saving
        $pdfResponse = $this->actingAs($owner)
            ->get(route('admin.candidates.clearance-pdf', $candidate));
        $pdfResponse->assertRedirect(route('admin.candidates.clearance-bundle', [$candidate, 'autoprint' => 1]));

        $bundleResponse = $this->actingAs($owner)
            ->get(route('admin.candidates.clearance-bundle', $candidate));
        $bundleResponse->assertStatus(200)
            ->assertSee('Bikash Gurung')
            ->assertSee('Prepared By')
            ->assertDontSee('MOFA:')
            ->assertDontSee('Download Raw Summary PDF');

        // CSV import creates/updates candidate cleanly
        $csvContent = "Name,Passport,MOFA,Job,Country,Company,Agent,Stage,Shram,Visa Date,Deploy Date,Created\n"
            ."Suman Karki,PA776655,E-112233,Electrician,Qatar,Al Rayyan Co,,Interview,No,2026-06-01,,\n";
        $csvFile = UploadedFile::fake()->createWithContent('import.csv', $csvContent);

        $this->actingAs($owner)->post('/portal/candidates/import', [
            'csv_file' => $csvFile,
        ])->assertRedirect();

        $this->assertDatabaseHas('candidates', [
            'passport_no' => 'PA776655',
            'full_name' => 'Suman Karki',
            'country' => 'Qatar',
        ]);
    }

    public function test_user_self_service_profile_and_password_update(): void
    {
        $owner = User::query()->where('is_owner', true)->firstOrFail();
        $owner->update(['password' => Hash::make('PhrAdmin#1077')]);

        $this->actingAs($owner)->put('/portal/profile', [
            'name' => 'Ayush Neupane CAO',
            'email' => $owner->email,
            'phone' => $owner->phone,
            'current_password' => 'PhrAdmin#1077',
            'new_password' => 'NewOwnerPass#99',
            'new_password_confirmation' => 'NewOwnerPass#99',
        ])->assertRedirect();

        $owner->refresh();
        $this->assertSame('Ayush Neupane CAO', $owner->name);
        $this->assertTrue(Hash::check('NewOwnerPass#99', $owner->password));
    }

    public function test_cms_customizer_hero_video_countries_sectors_and_xss_sanitization(): void
    {
        Storage::fake('public');
        $owner = User::query()->where('is_owner', true)->firstOrFail();
        $owner->update(['password' => Hash::make('PhrAdmin#1077')]);

        // Test HtmlSanitizer removes XSS & unsafe CSS
        $sanitizer = new HtmlSanitizer;
        $dirty = '<p style="position:fixed;color:red" onclick="alert(1)">Safe Text</p><script>alert(9)</script><a href="javascript:evil()">Link</a>';
        $clean = $sanitizer->clean($dirty);
        $this->assertStringNotContainsString('<script>', $clean);
        $this->assertStringNotContainsString('onclick', $clean);
        $this->assertStringNotContainsString('javascript:', $clean);
        $this->assertStringContainsString('Safe Text', $clean);

        // Save Hero Video & Custom Brand Colors via Settings Customizer
        $fakeMp4 = UploadedFile::fake()->create('hero-loop.mp4', 500, 'video/mp4');
        $this->actingAs($owner)->put('/portal/settings', [
            'settings' => [
                'hero_media_type' => 'video',
                'brand_primary_color' => '#007744',
            ],
            'files' => [
                'hero_bg_video' => $fakeMp4,
            ],
        ])->assertRedirect();

        $this->assertSame('video', SiteSetting::getValue('hero_media_type'));
        $this->assertSame('#007744', SiteSetting::getValue('brand_primary_color'));
        $this->assertStringContainsString('.mp4', (string) SiteSetting::getValue('hero_bg_video'));

        // Public homepage reflects video hero, pill CSS & developer credit link + WhatsApp + Translate
        $home = $this->get('/');
        $home->assertStatus(200);
        $home->assertSee('<video', false);
        $home->assertSee('--phr-primary: #007744', false);
        $home->assertSee('https://ayushneupane13.com.np/', false);
        $home->assertSee('id="phr-lang-select"', false);
        $home->assertSee('wa.me/', false);

        // Country & Sector CRUD + Public Pill Breadcrumbs
        $this->actingAs($owner)->post('/portal/countries', [
            'name' => 'Poland',
            'iso_code' => 'pl',
            'key_sectors' => 'Manufacturing, Logistics',
            'is_published' => '1',
        ])->assertRedirect(route('admin.countries.index'));
        $this->assertTrue(Country::query()->where('name', 'Poland')->exists());

        $this->actingAs($owner)->post('/portal/sectors', [
            'name' => 'Caregiving & Healthcare',
            'roles_list' => 'Caregiver, Nurse Assistant',
            'is_published' => '1',
        ])->assertRedirect(route('admin.sectors.index'));
        $this->assertTrue(Sector::query()->where('name', 'Caregiving & Healthcare')->exists());

        // Pill breadcrumb appears on public internal pages
        $this->get('/countries')->assertStatus(200)->assertSee('aria-label="Breadcrumb"', false)->assertSee('Countries');
        $this->get('/privacy-policy')->assertStatus(200)->assertSee('Privacy Policy');

        // Published CMS page content strips script injection
        $this->actingAs($owner)->post('/portal/pages', [
            'title' => 'Compliance Notice',
            'content' => '<p>Verified policy</p><script>alert("xss")</script>',
            'is_published' => '1',
        ])->assertRedirect(route('admin.pages.index'));
        $page = Page::query()->where('slug', 'compliance-notice')->firstOrFail();
        $this->assertStringNotContainsString('<script>', $page->content);
    }

    public function test_friendly_error_pages_render_without_leaking_internals(): void
    {
        $owner = User::query()->where('is_owner', true)->firstOrFail();
        $owner->update(['password' => Hash::make('PhrAdmin#1077')]);
        $agent = User::query()->create([
            'name' => 'No Perm Agent',
            'email' => 'noperm@pashupatihr.com',
            'phone' => '9800776655',
            'password' => Hash::make('StrongPass#123'),
            'role' => 'agent',
            'status' => 'active',
        ]);

        // 403 renders friendly access restricted page without raw internals
        $forbidden = $this->actingAs($agent)->get('/portal/permissions');
        $forbidden->assertStatus(403);
        $forbidden->assertSee('You Do Not Have Permission for This Action');
        $forbidden->assertDontSee('Whoops', false);

        // Portal header displays top profile beside logo (no bottom sidebar logout block duplicate)
        $dash = $this->actingAs($owner)->get('/portal/dashboard');
        $dash->assertStatus(200);
        $dash->assertSee('phr-logo-transparent.png', false);
        $dash->assertSee('https://ayushneupane13.com.np/', false);
    }

    public function test_local_testing_otp_preview_displays_when_env_is_local_with_log_mailer(): void
    {
        Mail::fake();
        $this->app->detectEnvironment(fn (): string => 'local');
        config(['mail.default' => 'log']);

        $owner = User::query()->where('is_owner', true)->firstOrFail();
        $owner->update(['password' => Hash::make('PhrAdmin#1077')]);

        $this->withSession(['_token' => 'test-csrf'])->post('/login', [
            '_token' => 'test-csrf',
            'login_id' => $owner->email,
            'password' => 'PhrAdmin#1077',
        ])->assertRedirect(route('login.otp'));

        $capturedCode = null;
        Mail::assertSent(LoginVerificationCodeMail::class, function (LoginVerificationCodeMail $mail) use (&$capturedCode): bool {
            $capturedCode = $mail->code;

            return true;
        });

        $this->get('/verify-otp')
            ->assertStatus(200)
            ->assertSee('Local Testing OTP Code')
            ->assertSee($capturedCode);
    }

    public function test_non_owner_admin_has_no_cms_until_owner_grants_permission_and_document_manager_creates_staff_positions(): void
    {
        $owner = User::query()->where('is_owner', true)->firstOrFail();

        $subAdmin = User::query()->create([
            'name' => 'Secondary Admin',
            'email' => 'subadmin@pashupatihr.com',
            'phone' => '9800221100',
            'password' => Hash::make('StrongPass#123'),
            'role' => 'admin',
            'position_title' => 'Operations Manager',
            'status' => 'active',
        ]);

        // Admin without explicit cms_customizer override cannot access CMS or Owner Permissions
        $this->actingAs($subAdmin)->get('/portal/dashboard')->assertStatus(200);
        $this->actingAs($subAdmin)->get('/portal/candidates')->assertStatus(200);
        $this->actingAs($subAdmin)->get('/portal/settings')->assertStatus(403);
        $this->actingAs($subAdmin)->get('/portal/pages')->assertStatus(403);
        $this->actingAs($subAdmin)->get('/portal/permissions')->assertStatus(403);

        // Owner grants cms_customizer to Secondary Admin
        $this->actingAs($owner)->patch('/portal/permissions', [
            'permissions' => [
                $subAdmin->id => [
                    'candidates' => '1',
                    'deployment_records' => '1',
                    'payroll' => '1',
                    'rent' => '1',
                    'users' => '1',
                    'cms_customizer' => '1',
                ],
            ],
        ])->assertRedirect();

        $subAdmin->refresh();
        $this->actingAs($subAdmin)->get('/portal/settings')->assertStatus(200);

        // Document Manager granted create_staff_roles can create Receptionist & Kitchen Staff with named positions
        $docManager = User::query()->create([
            'name' => 'Sita Sharma',
            'email' => 'docmanager@pashupatihr.com',
            'phone' => '9800334455',
            'password' => Hash::make('StrongPass#123'),
            'role' => 'staff',
            'position_title' => 'Document Manager',
            'permissions' => ['candidates' => true, 'create_staff_roles' => true, 'deployment_records' => true],
            'status' => 'active',
        ]);

        $this->actingAs($docManager)->get('/portal/deployments')->assertStatus(200);

        $this->actingAs($docManager)->post('/portal/users', [
            'name' => 'Maya Gurung',
            'email' => 'reception@pashupatihr.com',
            'phone' => '9800445566',
            'role' => 'admin', // attempted escalation downgrades to staff
            'position_title' => 'Receptionist',
            'status' => 'active',
            'password' => 'TempPass#9988',
            'password_confirmation' => 'TempPass#9988',
        ])->assertRedirect(route('admin.users.index'));

        $receptionist = User::query()->where('email', 'reception@pashupatihr.com')->firstOrFail();
        $this->assertSame('staff', $receptionist->role);
        $this->assertSame('Receptionist', $receptionist->position_title);

        $this->actingAs($docManager)->post('/portal/users', [
            'name' => 'Ram Bahadur',
            'email' => 'kitchen@pashupatihr.com',
            'phone' => '9800556677',
            'role' => 'staff',
            'position_title' => 'Kitchen Staff',
            'status' => 'active',
            'password' => 'TempPass#9988',
            'password_confirmation' => 'TempPass#9988',
        ])->assertRedirect(route('admin.users.index'));

        $this->assertDatabaseHas('users', ['email' => 'kitchen@pashupatihr.com', 'position_title' => 'Kitchen Staff']);
    }

    public function test_agent_pin_only_creation_and_direct_pin_login(): void
    {
        $owner = User::query()->where('is_owner', true)->firstOrFail();

        // Owner creates an agent WITHOUT entering a password — PIN only
        $response = $this->actingAs($owner)->post('/portal/users', [
            'name' => 'Field Agent Ramesh',
            'email' => 'pinagent@pashupatihr.com',
            'phone' => '9812345678',
            'role' => 'agent',
            'agent_pin' => '458912',
            'status' => 'active',
        ]);
        $response->assertRedirect(route('admin.users.index'));
        $response->assertSessionHas('generated_pin');

        $agent = User::query()->where('email', 'pinagent@pashupatihr.com')->firstOrFail();
        $this->assertFalse($agent->must_change_password);
        $this->assertTrue(Hash::check('458912', $agent->agent_pin));

        // Agent signs in directly with phone/email + 6-digit PIN without password or email OTP
        $this->post('/logout');
        $pinLogin = $this->post('/login', [
            'login_id' => '9812345678',
            'password' => '458912',
        ]);
        $pinLogin->assertRedirect(route('agent.dashboard'));
        $this->assertAuthenticatedAs($agent);
    }

    public function test_live_payroll_and_rent_support_half_payment_edit_and_hard_delete(): void
    {
        $owner = User::query()->where('is_owner', true)->firstOrFail();
        $staff = User::query()->create([
            'name' => 'Live Payroll Staff',
            'email' => 'livepayroll@pashupatihr.com',
            'phone' => '9800889900',
            'password' => Hash::make('StrongPass#123'),
            'role' => 'staff',
            'status' => 'active',
            'salary' => 30000,
        ]);

        // Create salary & verify half payment + edit + delete
        $this->actingAs($owner)->post('/portal/payroll', [
            'staff_id' => $staff->id,
            'month' => 11,
            'year' => 2026,
            'amount' => 30000,
        ])->assertRedirect();

        $payroll = StaffPayrollDue::query()->where('staff_id', $staff->id)->where('salary_month', 11)->firstOrFail();

        $this->actingAs($owner)->patch("/portal/payroll/{$payroll->id}/paid", ['pay_mode' => 'half'])->assertRedirect();
        $payroll->refresh();
        $this->assertSame('partial', $payroll->status);
        $this->assertEquals(15000.0, (float) $payroll->paid_amount);
        $this->assertEquals(15000.0, $payroll->remainingAmount());

        // Partial payroll payment must appear in payment history view
        $this->actingAs($owner)->get("/portal/payroll?staff_id={$staff->id}")
            ->assertStatus(200)
            ->assertSee('Partial (Left: NPR 15,000.00)');

        $this->actingAs($owner)->put("/portal/payroll/{$payroll->id}", [
            'salary_month' => 11,
            'salary_year' => 2026,
            'due_amount' => 34000,
        ])->assertRedirect();
        $payroll->refresh();
        $this->assertEquals(34000.0, (float) $payroll->due_amount);

        $this->actingAs($owner)->delete("/portal/payroll/{$payroll->id}")->assertRedirect();
        $this->assertDatabaseMissing('staff_payroll_dues', ['id' => $payroll->id]);

        // Office rent half payment, edit, and hard delete
        $this->actingAs($owner)->post('/portal/rent', [
            'month' => 12,
            'year' => 2026,
            'amount' => 80000,
        ])->assertRedirect();

        $rent = OfficeRentDue::query()->where('rent_month', 12)->where('rent_year', 2026)->firstOrFail();
        $this->actingAs($owner)->patch("/portal/rent/{$rent->id}/paid", ['pay_mode' => 'half'])->assertRedirect();
        $rent->refresh();
        $this->assertSame('partial', $rent->status);
        $this->assertEquals(40000.0, (float) $rent->paid_amount);

        // Partial rent payment must appear in rent payment history view
        $this->actingAs($owner)->get('/portal/rent')
            ->assertStatus(200)
            ->assertSee('Partial (Left: NPR 40,000.00)');

        $this->actingAs($owner)->put("/portal/rent/{$rent->id}", [
            'rent_month' => 12,
            'rent_year' => 2026,
            'due_amount' => 85000,
        ])->assertRedirect();
        $this->assertEquals(85000.0, (float) $rent->fresh()->due_amount);

        $this->actingAs($owner)->delete("/portal/rent/{$rent->id}")->assertRedirect();
        $this->assertDatabaseMissing('office_rent_dues', ['id' => $rent->id]);
    }

    public function test_dossier_bundle_view_vacancy_image_upload_hard_delete_and_live_chat(): void
    {
        Storage::fake('public');
        Storage::fake('local');
        $owner = User::query()->where('is_owner', true)->firstOrFail();

        // Candidates Ledger does not render Dossier PDF button (handled by Candidate Flight Docs section)
        $ledger = $this->actingAs($owner)->get(route('admin.candidates.index'));
        $ledger->assertStatus(200);
        $ledger->assertDontSee('Dossier PDF');

        // Candidate dossier bundle page shows Prepared By & Authorized By (no Registered Agent / Staff)
        $candidate = Candidate::query()->firstOrFail();
        $bundle = $this->actingAs($owner)->get(route('admin.candidates.clearance-bundle', $candidate));
        $bundle->assertStatus(200);
        $bundle->assertSee('Print / Save Dossier PDF');
        $bundle->assertSee('Dossier File Clearance Checklist');
        $bundle->assertSee('Prepared By', false);
        $bundle->assertSee('Authorized By', false);
        $bundle->assertDontSee('Registered Agent / Staff', false);

        // Vacancy creation with image upload succeeds cleanly
        $this->actingAs($owner)->post('/portal/vacancies', [
            'title' => 'Solar Electrician',
            'country' => 'Qatar',
            'positions_count' => 12,
            'description' => 'Commercial solar panel wiring and testing.',
            'status' => 'published',
            'image' => UploadedFile::fake()->image('solar.jpg', 1000, 600),
        ])->assertRedirect(route('admin.vacancies.index'));

        // Public page keeps chat responses hidden behind AJAX /chat/ask and English default
        $home = $this->get('/');
        $home->assertStatus(200);
        $home->assertSee('Language (Default: English)');
        $home->assertSee('Scroll back to top');
        $home->assertDontSee('Itahari, Sunsari, Nepal\nPhone:', false);

        $this->postJson(route('chat.ask'), ['message' => 'Which vacancies are open?'])
            ->assertStatus(200)
            ->assertJsonFragment(['label' => 'All Vacancies']);

        $this->postJson(route('chat.ask'), ['message' => 'head office phone number'])
            ->assertStatus(200)
            ->assertSee('+977-01-5923100');

        // Deleting candidate permanently removes record from DB
        $this->actingAs($owner)->delete("/portal/candidates/{$candidate->id}")->assertRedirect();
        $this->assertDatabaseMissing('candidates', ['id' => $candidate->id]);
    }

    public function test_candidate_flight_docs_preserves_files_embeds_images_in_pdf_and_renders_branded_otp_mail(): void
    {
        Storage::fake('public');
        Storage::fake('local');
        $owner = User::query()->where('is_owner', true)->firstOrFail();

        $candidate = Candidate::query()->create([
            'user_id' => $owner->id,
            'full_name' => 'Prakash Limbu',
            'passport_no' => 'NP887766',
            'country' => 'UAE',
            'stage' => 'Approved',
            'shram_ready' => 'No',
        ]);

        // Upload photo + airline ticket image + PDF visa document via Candidate Flight Docs page
        $photo = UploadedFile::fake()->image('candidate-face.jpg', 500, 500);
        $ticket = UploadedFile::fake()->image('ticket.png', 700, 500);
        $visaPdf = UploadedFile::fake()->create('visa-clearance.pdf', 120, 'application/pdf');

        $this->actingAs($owner)->put(route('admin.flight-docs.update', $candidate), [
            'shram_ready' => 'Yes',
            'visa_date' => '2026-12-10',
            'photo' => $photo,
            'dossier' => [
                'airline_ticket' => $ticket,
                'visa' => $visaPdf,
            ],
        ])->assertRedirect(route('admin.flight-docs.show', $candidate));

        $candidate->refresh();
        $savedPhoto = $candidate->photo;
        $this->assertNotEmpty($savedPhoto);
        $this->assertSame($owner->name, $candidate->prepared_by_name);
        $this->assertTrue($candidate->hasDossierFile('airline_ticket'));
        $this->assertTrue($candidate->hasDossierFile('visa'));

        // Upload shram WITHOUT re-uploading photo, ticket, or PDF -> earlier uploads MUST persist
        $shramImg = UploadedFile::fake()->image('shram-stamp.jpg', 700, 500);
        $this->actingAs($owner)->put(route('admin.flight-docs.update', $candidate), [
            'shram_ready' => 'Yes',
            'dossier' => ['shram' => $shramImg],
        ])->assertRedirect(route('admin.flight-docs.show', $candidate));

        $candidate->refresh();
        $this->assertSame($savedPhoto, $candidate->photo);
        $this->assertTrue($candidate->hasDossierFile('airline_ticket'));
        $this->assertTrue($candidate->hasDossierFile('visa'));
        $this->assertTrue($candidate->hasDossierFile('shram'));

        // Branded Dossier Bundle shows uploaded images and PDF appendices cleanly without MOFA or raw PDF links
        $pdfResp = $this->actingAs($owner)->get(route('admin.candidates.clearance-pdf', $candidate));
        $pdfResp->assertRedirect(route('admin.candidates.clearance-bundle', [$candidate, 'autoprint' => 1]));

        $bundleResp = $this->actingAs($owner)->get(route('admin.candidates.clearance-bundle', $candidate));
        $bundleResp->assertStatus(200)
            ->assertSee('Prakash Limbu')
            ->assertSee($owner->name)
            ->assertSee('#toolbar=0&navpanes=0&scrollbar=0&view=FitH', false)
            ->assertSee('pdf-canvas-pages', false)
            ->assertSee('height: 1140px;', false)
            ->assertSee('pdf.min.js', false)
            ->assertDontSee('MOFA:')
            ->assertDontSee('Download Raw Summary PDF');

        // Branded OTP Email renders PHR identity & OTP code cleanly
        $otpMail = new LoginVerificationCodeMail('654321', $owner);
        $renderedMail = $otpMail->render();
        $this->assertStringContainsString('Pashupati HR Solution Pvt. Ltd.', $renderedMail);
        $this->assertStringContainsString('654321', $renderedMail);
        $this->assertStringContainsString('1400/074/075', $renderedMail);
    }

    public function test_chunked_upload_middleware_job_demands_permission_sectors_and_english_translate(): void
    {
        Storage::fake('public');
        Storage::fake('local');
        $owner = User::query()->where('is_owner', true)->firstOrFail();
        $owner->update([
            'password' => Hash::make('PhrAdmin#1077'),
            'last_verified_at' => now(),
            'must_change_password' => false,
        ]);

        // Authenticate via real session login + Email OTP (without actingAs) so middleware order matches live browser requests
        Mail::fake();
        $this->post('/login', [
            'login_id' => $owner->email,
            'password' => 'PhrAdmin#1077',
            'remember' => '1',
        ])->assertRedirect(route('login.otp'));

        $sentOtp = null;
        Mail::assertSent(LoginVerificationCodeMail::class, function (LoginVerificationCodeMail $mail) use (&$sentOtp): bool {
            $sentOtp = $mail->code;

            return true;
        });

        $this->from('/verify-otp')
            ->post('/verify-otp', ['code' => $sentOtp])
            ->assertRedirect(route('admin.dashboard'));

        // Split a valid PNG across 2 chunks and submit via staged_files to Website Customizer
        $sourcePng = UploadedFile::fake()->image('hero-banner.png', 400, 240);
        $bytes = (string) file_get_contents($sourcePng->getRealPath());
        $half = max(1, intdiv(strlen($bytes), 2));
        $uploadId = '12345678-1234-4123-8123-1234567890ab';

        $this->postJson(route('portal.upload-chunk'), [
            'upload_id' => $uploadId,
            'chunk_index' => 0,
            'total_chunks' => 2,
            'original_name' => 'hero-banner.png',
            'chunk' => UploadedFile::fake()->createWithContent('part0.bin', substr($bytes, 0, $half)),
        ])->assertStatus(200)->assertJson(['status' => 'partial']);

        $completeResp = $this->postJson(route('portal.upload-chunk'), [
            'upload_id' => $uploadId,
            'chunk_index' => 1,
            'total_chunks' => 2,
            'original_name' => 'hero-banner.png',
            'chunk' => UploadedFile::fake()->createWithContent('part1.bin', substr($bytes, $half)),
        ])->assertStatus(200)->assertJson(['status' => 'complete']);

        $token = $completeResp->json('token');

        $this->from(route('admin.settings.index'))
            ->put(route('admin.settings.update'), [
                'staged_files' => [
                    'files' => [
                        'hero_bg_image' => $token,
                    ],
                ],
            ])->assertRedirect(route('admin.settings.index'));

        $storedHero = SiteSetting::getValue('hero_bg_image');
        $this->assertNotEmpty($storedHero);
        $this->assertStringStartsWith('/storage/branding/', $storedHero);
        Storage::disk('public')->assertExists('branding/'.basename($storedHero));

        // Main site immediately renders the newly uploaded hero background image and keeps chat copy out of DOM
        $this->get('/')
            ->assertStatus(200)
            ->assertSee($storedHero, false)
            ->assertSee('id="phr-lang-select"', false)
            ->assertSee('English (Default)')
            ->assertDontSee('messages: [')
            ->assertDontSee('Namaste! Ask me about')
            ->assertDontSee('Open Demands');

        $this->postJson(route('chat.ask'), ['init' => true])
            ->assertStatus(200)
            ->assertJsonFragment(['label' => 'Open Demands']);

        // Uploading a hero background video automatically switches hero_media_type to video and plays on homepage
        $heroMp4 = UploadedFile::fake()->create('officeintro.mp4', 200, 'video/mp4');
        $this->from(route('admin.settings.index'))
            ->put(route('admin.settings.update'), [
                'settings' => ['hero_media_type' => 'image'],
                'files' => ['hero_bg_video' => $heroMp4],
            ])->assertRedirect(route('admin.settings.index'));

        $storedVideo = SiteSetting::getValue('hero_bg_video');
        $this->assertSame('video', SiteSetting::getValue('hero_media_type'));
        $this->assertStringStartsWith('/storage/branding/', (string) $storedVideo);
        $this->get('/')->assertStatus(200)->assertSee('<video src="'.asset(ltrim((string) $storedVideo, '/')).'"', false);

        // Candidate registration form omits dossier upload grid (handled by Candidate Flight Docs)
        $this->get('/portal/candidates/create')
            ->assertStatus(200)
            ->assertDontSee('Portfolio Dossier Uploads');

        // User with only job_demands permission can manage Job Demands without full CMS
        $demandsStaff = User::query()->create([
            'name' => 'Demand Officer',
            'email' => 'demands@pashupatihr.com',
            'password' => Hash::make('StrongPass#123'),
            'role' => 'staff',
            'status' => 'active',
            'must_change_password' => false,
            'permissions' => ['job_demands' => true],
        ]);

        $this->actingAs($demandsStaff)->get('/portal/vacancies')->assertStatus(200)->assertSee('Job Demands');
        $this->actingAs($demandsStaff)->get('/portal/pages')->assertStatus(403);
        $this->actingAs($demandsStaff)->get('/portal/contacts')->assertStatus(403);

        // User granted enquiries permission can manage Enquiries without full CMS
        $enquiryStaff = User::query()->create([
            'name' => 'Enquiry Desk',
            'email' => 'enquiry-desk@pashupatihr.com',
            'password' => Hash::make('StrongPass#123'),
            'role' => 'staff',
            'status' => 'active',
            'must_change_password' => false,
            'permissions' => ['enquiries' => true],
        ]);

        $this->actingAs($enquiryStaff)->get('/portal/contacts')->assertStatus(200)->assertSee('Enquiries');
        $this->actingAs($enquiryStaff)->get('/portal/settings')->assertStatus(403);

        $demandBanner = UploadedFile::fake()->image('demand-poster.png', 800, 1000);
        $this->actingAs($demandsStaff)->post('/portal/vacancies', [
            'title' => 'Scaffolders Required UAE',
            'country' => 'UAE',
            'company_name' => 'Al Naboodah',
            'positions_count' => 25,
            'status' => 'published',
            'description' => '<p>Urgent demand for certified scaffolders.</p>',
            'image' => $demandBanner,
        ])->assertRedirect(route('admin.vacancies.index'));

        $vacancy = JobVacancy::query()->where('title', 'Scaffolders Required UAE')->firstOrFail();

        // Public UI checks: Sectors keeps crisp SVG icons (no CO text box), Job Demands renders full uncropped banners
        $this->get('/sectors')
            ->assertStatus(200)
            ->assertSee('Construction &amp; Infrastructure', false)
            ->assertSee('<svg class="h-6 w-6"', false)
            ->assertDontSee('>CO<', false);

        $this->get('/vacancies')
            ->assertStatus(200)
            ->assertSee('object-contain', false);

        $this->get(route('vacancies.show', $vacancy->slug))
            ->assertStatus(200)
            ->assertSee('object-contain', false);
    }
}
