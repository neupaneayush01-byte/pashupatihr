<?php

use App\Http\Controllers\Admin\ActivityLogController;
use App\Http\Controllers\Admin\CandidateController;
use App\Http\Controllers\Admin\ContactController as AdminContactController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\DocumentController as AdminDocumentController;
use App\Http\Controllers\Admin\GalleryController as AdminGalleryController;
use App\Http\Controllers\Admin\JobVacancyController;
use App\Http\Controllers\Admin\LeadershipController;
use App\Http\Controllers\Admin\PageController as AdminPageController;
use App\Http\Controllers\Admin\PayrollController;
use App\Http\Controllers\Admin\RentController;
use App\Http\Controllers\Admin\ServiceController as AdminServiceController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Agent\DashboardController as AgentDashboardController;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\Auth\PasswordResetController;
use App\Http\Controllers\Portal\ChunkUploadController;
use App\Http\Controllers\Portal\CountryController as PortalCountryController;
use App\Http\Controllers\Portal\FlightDocsController;
use App\Http\Controllers\Portal\PermissionController;
use App\Http\Controllers\Portal\ProfileController;
use App\Http\Controllers\Portal\SectorController as PortalSectorController;
use App\Http\Controllers\Public\ChatController;
use App\Http\Controllers\Public\ContactController;
use App\Http\Controllers\Public\HomeController;
use App\Http\Controllers\Public\SeoController;
use App\Http\Controllers\Public\SitePageController;
use App\Http\Controllers\Public\TrackController;
use App\Http\Controllers\Staff\DashboardController as StaffDashboardController;
use App\Http\Middleware\ResolveChunkedUploadsMiddleware;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Public Website Routes
|--------------------------------------------------------------------------
*/
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/about-us', [SitePageController::class, 'about'])->name('about');
Route::get('/vision-and-mission', [SitePageController::class, 'visionMission'])->name('vision-mission');
Route::get('/message-from-board', [SitePageController::class, 'boardMessages'])->name('board-messages');
Route::get('/management-team', [SitePageController::class, 'team'])->name('team');
Route::get('/services', [SitePageController::class, 'services'])->name('services');
Route::get('/countries', [SitePageController::class, 'countries'])->name('countries');
Route::get('/sectors', [SitePageController::class, 'sectors'])->name('sectors');
Route::get('/vacancies', [SitePageController::class, 'vacancies'])->name('vacancies.index');
Route::get('/vacancies/{slug}', [SitePageController::class, 'showVacancy'])->name('vacancies.show');
Route::get('/gallery', [SitePageController::class, 'gallery'])->name('gallery');
Route::get('/documents', [SitePageController::class, 'documents'])->name('documents');
Route::get('/privacy-policy', [SitePageController::class, 'privacy'])->name('privacy');

Route::match(['get', 'post'], '/track', [TrackController::class, 'index'])
    ->middleware('throttle:track')
    ->name('track');

Route::get('/contact', [ContactController::class, 'show'])->name('contact');
Route::post('/contact', [ContactController::class, 'store'])
    ->middleware('throttle:contact')
    ->name('contact.store');

Route::post('/chat/ask', [ChatController::class, 'ask'])
    ->middleware('throttle:track')
    ->name('chat.ask');

Route::get('/pages/{slug}', [SitePageController::class, 'showPage'])->name('pages.show');

/*
|--------------------------------------------------------------------------
| Technical SEO Endpoints
|--------------------------------------------------------------------------
*/
Route::get('/sitemap.xml', [SeoController::class, 'sitemap'])->name('sitemap');
Route::get('/robots.txt', [SeoController::class, 'robots'])->name('robots');

/*
|--------------------------------------------------------------------------
| Permanent 301 Redirects from Legacy PHP URLs
|--------------------------------------------------------------------------
*/
$legacyRedirects = [
    '/home.php' => '/',
    '/public/home.php' => '/',
    '/pashupatihr/public/home.php' => '/',
    '/public/aboutus.php' => '/about-us',
    '/pashupatihr/public/aboutus.php' => '/about-us',
    '/public/vision&mission.php' => '/vision-and-mission',
    '/pashupatihr/public/vision&mission.php' => '/vision-and-mission',
    '/public/mesboard.php' => '/message-from-board',
    '/pashupatihr/public/mesboard.php' => '/message-from-board',
    '/public/services.php' => '/services',
    '/pashupatihr/public/services.php' => '/services',
    '/public/countries.php' => '/countries',
    '/pashupatihr/public/countries.php' => '/countries',
    '/public/sector.php' => '/sectors',
    '/pashupatihr/public/sector.php' => '/sectors',
    '/public/documents.php' => '/documents',
    '/pashupatihr/public/documents.php' => '/documents',
    '/public/track.php' => '/track',
    '/pashupatihr/public/track.php' => '/track',
    '/public/contact.php' => '/contact',
    '/pashupatihr/public/contact.php' => '/contact',
    '/login.php' => '/login',
    '/pashupatihr/login.php' => '/login',
];

foreach ($legacyRedirects as $legacyPath => $targetPath) {
    Route::permanentRedirect($legacyPath, $targetPath);
}

/*
|--------------------------------------------------------------------------
| Authentication, Email OTP & Password Reset
|--------------------------------------------------------------------------
*/
Route::middleware('guest')->group(function (): void {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:login')->name('login.submit');

    Route::get('/verify-otp', [AuthController::class, 'showOtpForm'])->name('login.otp');
    Route::post('/verify-otp', [AuthController::class, 'verifyOtp'])->name('login.otp.verify');
    Route::post('/verify-otp/resend', [AuthController::class, 'resendOtp'])->name('login.otp.resend');

    Route::get('/forgot-password', [PasswordResetController::class, 'showForgotForm'])->name('password.request');
    Route::post('/forgot-password', [PasswordResetController::class, 'sendResetLink'])->name('password.email');
    Route::get('/reset-password/{token}', [PasswordResetController::class, 'showResetForm'])->name('password.reset');
    Route::post('/reset-password', [PasswordResetController::class, 'resetPassword'])->name('password.update');
});

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

/*
|--------------------------------------------------------------------------
| Protected Portal (Hidden Path Prefix /portal, Enforces Active & Password Changed)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'password.changed', ResolveChunkedUploadsMiddleware::class])->prefix('portal')->group(function (): void {
    // Self-service Profile & Mandatory First-Login Password Change
    Route::get('/force-password-change', [ProfileController::class, 'showForcePassword'])->name('portal.password.force');
    Route::post('/force-password-change', [ProfileController::class, 'updateForcePassword'])->name('portal.password.force.update');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('portal.profile.edit');
    Route::put('/profile', [ProfileController::class, 'update'])->name('portal.profile.update');
    Route::post('/upload-chunk', [ChunkUploadController::class, 'store'])->name('portal.upload-chunk');

    // Role Dashboards
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])
        ->middleware('role:admin')
        ->name('admin.dashboard');

    Route::get('/staff-dashboard', [StaffDashboardController::class, 'index'])
        ->middleware('role:staff,admin')
        ->name('staff.dashboard');

    Route::get('/agent-dashboard', [AgentDashboardController::class, 'index'])
        ->middleware('role:agent')
        ->name('agent.dashboard');

    // Owner-Only Permissions Manager
    Route::get('/permissions', [PermissionController::class, 'index'])->name('portal.permissions.index');
    Route::patch('/permissions', [PermissionController::class, 'update'])->name('portal.permissions.update');

    // Candidates Sourcing Ledger, 8-Doc Clearance Dossier & Shram PDF
    Route::middleware('permission:candidates,deployment_records')->group(function (): void {
        Route::get('/candidates', [CandidateController::class, 'index'])->name('admin.candidates.index');
        Route::get('/candidates/create', [CandidateController::class, 'create'])->name('admin.candidates.create');
        Route::post('/candidates', [CandidateController::class, 'store'])->name('admin.candidates.store');
        Route::get('/candidates/export', [CandidateController::class, 'export'])->name('admin.candidates.export');
        Route::post('/candidates/import', [CandidateController::class, 'importCsv'])->name('admin.candidates.import');
        Route::post('/candidates/bulk', [CandidateController::class, 'bulkAction'])->name('admin.candidates.bulk');
        Route::get('/candidates/{candidate}/edit', [CandidateController::class, 'edit'])->name('admin.candidates.edit');
        Route::put('/candidates/{candidate}', [CandidateController::class, 'update'])->name('admin.candidates.update');
        Route::patch('/candidates/{candidate}/stage', [CandidateController::class, 'updateStage'])->name('admin.candidates.stage');
        Route::delete('/candidates/{candidate}', [CandidateController::class, 'destroy'])->name('admin.candidates.destroy');
        Route::get('/candidates/{candidate}/dossier/{slot}', [CandidateController::class, 'downloadDossierFile'])->name('admin.candidates.dossier.download');
        Route::get('/candidates/{candidate}/clearance-bundle', [CandidateController::class, 'clearanceBundle'])->name('admin.candidates.clearance-bundle');
        Route::get('/candidates/{candidate}/clearance-pdf', [CandidateController::class, 'downloadClearancePdf'])->name('admin.candidates.clearance-pdf');

        // Dedicated Candidate Flight Docs & Dossier Builder
        Route::get('/flight-docs', [FlightDocsController::class, 'index'])->name('admin.flight-docs.index');
        Route::get('/flight-docs/{candidate}', [FlightDocsController::class, 'show'])->name('admin.flight-docs.show');
        Route::put('/flight-docs/{candidate}', [FlightDocsController::class, 'update'])->name('admin.flight-docs.update');
    });

    // Dedicated Deployment Records (Only for Owner & users granted 'deployment_records')
    Route::get('/deployments', [CandidateController::class, 'deployments'])
        ->middleware('permission:deployment_records')
        ->name('admin.deployments.index');

    // Job Demands Management (Owner, job_demands, or cms_customizer)
    Route::middleware('permission:job_demands,cms_customizer')->group(function (): void {
        Route::resource('vacancies', JobVacancyController::class)->names('admin.vacancies')->except(['show']);
        Route::patch('/vacancies/{vacancy}/toggle-publish', [JobVacancyController::class, 'togglePublish'])->name('admin.vacancies.toggle-publish');
    });

    // Public Enquiries (Owner, enquiries, or cms_customizer)
    Route::middleware('permission:enquiries,cms_customizer')->group(function (): void {
        Route::get('/contacts', [AdminContactController::class, 'index'])->name('admin.contacts.index');
        Route::patch('/contacts/{contact}/status', [AdminContactController::class, 'updateStatus'])->name('admin.contacts.status');
        Route::delete('/contacts/{contact}', [AdminContactController::class, 'destroy'])->name('admin.contacts.destroy');
    });

    // Full CMS Customizer (Owner + Permitted Users)
    Route::middleware('permission:cms_customizer')->group(function (): void {
        Route::resource('pages', AdminPageController::class)->names('admin.pages')->except(['show']);
        Route::patch('/pages/{page}/toggle-publish', [AdminPageController::class, 'togglePublish'])->name('admin.pages.toggle-publish');

        Route::resource('services', AdminServiceController::class)->names('admin.services')->except(['show']);
        Route::resource('countries', PortalCountryController::class)->names('admin.countries')->except(['show']);
        Route::resource('sectors', PortalSectorController::class)->names('admin.sectors')->except(['show']);
        Route::resource('leadership', LeadershipController::class)->names('admin.leadership')->except(['show']);
        Route::resource('gallery', AdminGalleryController::class)->names('admin.gallery')->except(['show']);
        Route::resource('documents', AdminDocumentController::class)->names('admin.documents')->except(['show']);

        Route::get('/settings', [SettingController::class, 'index'])->name('admin.settings.index');
        Route::put('/settings', [SettingController::class, 'update'])->name('admin.settings.update');
    });

    // Users & Agents Management (Owner, full 'users', 'create_staff_roles', or 'create_agents_only')
    Route::middleware('permission:users,create_staff_roles,create_agents_only')->group(function (): void {
        Route::resource('users', UserController::class)->names('admin.users')->except(['show']);
        Route::patch('/users/{user}/toggle-status', [UserController::class, 'toggleStatus'])->name('admin.users.toggle-status');
        Route::post('/users/{user}/reset-password', [UserController::class, 'resetPassword'])->name('admin.users.reset-password');
    });

    // Office Rent
    Route::middleware('permission:rent')->group(function (): void {
        Route::get('/rent', [RentController::class, 'index'])->name('admin.rent.index');
        Route::post('/rent', [RentController::class, 'store'])->name('admin.rent.store');
        Route::put('/rent/{rent}', [RentController::class, 'update'])->name('admin.rent.update');
        Route::patch('/rent/{rent}/paid', [RentController::class, 'markPaid'])->name('admin.rent.paid');
        Route::delete('/rent/{rent}', [RentController::class, 'destroy'])->name('admin.rent.destroy');
    });

    // Staff Payroll
    Route::middleware('permission:payroll')->group(function (): void {
        Route::get('/payroll', [PayrollController::class, 'index'])->name('admin.payroll.index');
        Route::post('/payroll', [PayrollController::class, 'store'])->name('admin.payroll.store');
        Route::put('/payroll/{payroll}', [PayrollController::class, 'update'])->name('admin.payroll.update');
        Route::patch('/payroll/{payroll}/paid', [PayrollController::class, 'markPaid'])->name('admin.payroll.paid');
        Route::delete('/payroll/{payroll}', [PayrollController::class, 'destroy'])->name('admin.payroll.destroy');
    });

    // Activity Logs (Owner / Admin)
    Route::get('/activity-logs', [ActivityLogController::class, 'index'])
        ->middleware('role:admin')
        ->name('admin.activity.index');
});
