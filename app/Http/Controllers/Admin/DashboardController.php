<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Candidate;
use App\Models\ContactMessage;
use App\Models\Country;
use App\Models\GalleryItem;
use App\Models\JobVacancy;
use App\Models\LeadershipMember;
use App\Models\OfficeRentDue;
use App\Models\Page;
use App\Models\Service;
use App\Models\StaffPayrollDue;
use App\Models\User;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $enquiryStats = ContactMessage::query()
            ->selectRaw("SUM(CASE WHEN status != 'spam' THEN 1 ELSE 0 END) as total_enquiries")
            ->selectRaw("SUM(CASE WHEN status = 'new' THEN 1 ELSE 0 END) as new_enquiries")
            ->first();

        $vacancyStats = JobVacancy::query()
            ->selectRaw('COUNT(*) as total_vacancies')
            ->selectRaw("SUM(CASE WHEN status = 'published' THEN 1 ELSE 0 END) as published_vacancies")
            ->selectRaw("SUM(CASE WHEN status = 'draft' THEN 1 ELSE 0 END) as draft_vacancies")
            ->first();

        $candidateStats = Candidate::query()
            ->selectRaw('COUNT(*) as total_candidates')
            ->selectRaw("SUM(CASE WHEN stage = 'Deployed' THEN 1 ELSE 0 END) as deployed_candidates")
            ->first();

        $userStats = User::query()
            ->selectRaw("SUM(CASE WHEN role = 'staff' THEN 1 ELSE 0 END) as total_staff")
            ->selectRaw("SUM(CASE WHEN role = 'agent' THEN 1 ELSE 0 END) as total_agents")
            ->first();

        $metrics = [
            'total_enquiries' => (int) ($enquiryStats->total_enquiries ?? 0),
            'new_enquiries' => (int) ($enquiryStats->new_enquiries ?? 0),
            'total_vacancies' => (int) ($vacancyStats->total_vacancies ?? 0),
            'published_vacancies' => (int) ($vacancyStats->published_vacancies ?? 0),
            'draft_vacancies' => (int) ($vacancyStats->draft_vacancies ?? 0),
            'total_candidates' => (int) ($candidateStats->total_candidates ?? 0),
            'deployed_candidates' => (int) ($candidateStats->deployed_candidates ?? 0),
            'pending_rent' => (float) OfficeRentDue::query()
                ->whereIn('status', ['pending', 'partial'])
                ->selectRaw('COALESCE(SUM(MAX(0, due_amount - paid_amount)), 0) as balance')
                ->value('balance'),
            'paid_rent' => (float) OfficeRentDue::query()
                ->selectRaw("COALESCE(SUM(CASE WHEN status = 'paid' THEN due_amount ELSE paid_amount END), 0) as paid_sum")
                ->value('paid_sum'),
            'pending_payroll' => (float) StaffPayrollDue::query()
                ->whereIn('status', ['pending', 'partial'])
                ->selectRaw('COALESCE(SUM(MAX(0, due_amount - paid_amount)), 0) as balance')
                ->value('balance'),
            'paid_payroll' => (float) StaffPayrollDue::query()
                ->selectRaw("COALESCE(SUM(CASE WHEN status = 'paid' THEN due_amount ELSE paid_amount END), 0) as paid_sum")
                ->value('paid_sum'),
            'total_staff' => (int) ($userStats->total_staff ?? 0),
            'total_agents' => (int) ($userStats->total_agents ?? 0),
        ];

        $contentOverview = [
            'pages' => Page::query()->count(),
            'services' => Service::query()->count(),
            'countries' => Country::query()->count(),
            'leadership' => LeadershipMember::query()->count(),
            'gallery' => GalleryItem::query()->count(),
        ];

        $pipeline = Candidate::query()
            ->selectRaw('stage, COUNT(*) as total')
            ->groupBy('stage')
            ->pluck('total', 'stage')
            ->all();

        $recentCandidates = Candidate::query()->with('agent')->latest()->take(5)->get();
        $shramReady = Candidate::query()->with('agent')->where('shram_ready', 'Yes')->latest('updated_at')->get();
        $ticketed = Candidate::query()->with('agent')->where('stage', 'Ticketed')->latest('updated_at')->get();
        $recentEnquiries = ContactMessage::query()->latest()->take(5)->get();
        $recentActivities = ActivityLog::query()->with('user')->latest('created_at')->take(10)->get();

        return view('admin.dashboard', compact(
            'metrics',
            'contentOverview',
            'pipeline',
            'recentCandidates',
            'shramReady',
            'ticketed',
            'recentEnquiries',
            'recentActivities'
        ));
    }
}
