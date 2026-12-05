<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Candidate;
use App\Models\Country;
use App\Models\DocumentItem;
use App\Models\GalleryItem;
use App\Models\JobVacancy;
use App\Models\LeadershipMember;
use App\Models\Sector;
use App\Models\Service;
use App\Models\SiteSetting;
use App\Services\SeoService;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(SeoService $seo): View
    {
        $baseDeployed = (int) SiteSetting::getValue('base_deployed_count', 5000);
        $baseCountries = (int) SiteSetting::getValue('base_countries_count', 7);

        $candStats = Candidate::query()
            ->selectRaw("
                COUNT(*) as total_candidates,
                SUM(CASE WHEN stage = 'Deployed' THEN 1 ELSE 0 END) as live_deployed,
                SUM(CASE WHEN stage != 'Deployed' THEN 1 ELSE 0 END) as in_process,
                COUNT(DISTINCT CASE WHEN stage = 'Deployed' THEN country END) as live_countries
            ")
            ->first();

        $totalCandidates = (int) ($candStats->total_candidates ?? 0);
        $liveDeployed = (int) ($candStats->live_deployed ?? 0);
        $inProcess = (int) ($candStats->in_process ?? 0);
        $liveCountries = (int) ($candStats->live_countries ?? 0);

        $stats = [
            'total_candidates' => $totalCandidates,
            'in_process' => $inProcess,
            'total_deployed' => $baseDeployed + $liveDeployed,
            'total_countries' => $baseCountries + $liveCountries,
        ];

        $services = Service::published()->take(6)->get();
        $countries = Country::published()->take(8)->get();
        $sectors = Sector::published()->take(8)->get();
        $vacancies = JobVacancy::published()->latest()->take(3)->get();
        $leadership = LeadershipMember::published()->where('role_group', 'board')->take(3)->get();
        $certifications = DocumentItem::published()->where('category', 'official_license')->take(4)->get();
        $gallery = GalleryItem::published()->take(4)->get();

        return view('public.home', [
            'stats' => $stats,
            'services' => $services,
            'countries' => $countries,
            'sectors' => $sectors,
            'vacancies' => $vacancies,
            'leadership' => $leadership,
            'certifications' => $certifications,
            'gallery' => $gallery,
            'schemas' => [
                $seo->organizationSchema(),
                $seo->websiteSchema(),
            ],
        ]);
    }
}
