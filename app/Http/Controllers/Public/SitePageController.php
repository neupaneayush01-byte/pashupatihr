<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Country;
use App\Models\DocumentItem;
use App\Models\GalleryItem;
use App\Models\JobVacancy;
use App\Models\LeadershipMember;
use App\Models\Page;
use App\Models\Sector;
use App\Models\Service;
use App\Services\SeoService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SitePageController extends Controller
{
    public function about(SeoService $seo): View
    {
        $page = Page::published()->where('slug', 'about-us')->first();
        $certifications = DocumentItem::published()->where('category', 'official_license')->get();

        return view('public.about', [
            'page' => $page,
            'certifications' => $certifications,
            'schemas' => [
                $seo->breadcrumbSchema([
                    ['name' => 'Home', 'url' => route('home')],
                    ['name' => 'About Us', 'url' => route('about')],
                ]),
            ],
        ]);
    }

    public function visionMission(SeoService $seo): View
    {
        $page = Page::published()->where('slug', 'vision-and-mission')->first();

        return view('public.vision-mission', [
            'page' => $page,
            'schemas' => [
                $seo->breadcrumbSchema([
                    ['name' => 'Home', 'url' => route('home')],
                    ['name' => 'Vision & Mission', 'url' => route('vision-mission')],
                ]),
            ],
        ]);
    }

    public function boardMessages(SeoService $seo): View
    {
        $boardMembers = LeadershipMember::published()->where('role_group', 'board')->get();
        $managementMembers = LeadershipMember::published()->where('role_group', 'management')->get();
        $teamPhotos = GalleryItem::published()->take(4)->get();

        return view('public.board-messages', [
            'boardMembers' => $boardMembers,
            'managementMembers' => $managementMembers,
            'teamPhotos' => $teamPhotos,
            'schemas' => [
                $seo->breadcrumbSchema([
                    ['name' => 'Home', 'url' => route('home')],
                    ['name' => 'Message from Board', 'url' => route('board-messages')],
                ]),
            ],
        ]);
    }

    public function team(SeoService $seo): View
    {
        $boardMembers = LeadershipMember::published()->where('role_group', 'board')->get();
        $managementMembers = LeadershipMember::published()->where('role_group', 'management')->get();

        return view('public.team', [
            'boardMembers' => $boardMembers,
            'managementMembers' => $managementMembers,
            'schemas' => [
                $seo->breadcrumbSchema([
                    ['name' => 'Home', 'url' => route('home')],
                    ['name' => 'Management Team', 'url' => route('team')],
                ]),
            ],
        ]);
    }

    public function services(SeoService $seo): View
    {
        $services = Service::published()->get();

        return view('public.services', [
            'services' => $services,
            'schemas' => [
                $seo->breadcrumbSchema([
                    ['name' => 'Home', 'url' => route('home')],
                    ['name' => 'Our Services', 'url' => route('services')],
                ]),
            ],
        ]);
    }

    public function countries(SeoService $seo): View
    {
        $countries = Country::published()->get();

        return view('public.countries', [
            'countries' => $countries,
            'schemas' => [
                $seo->breadcrumbSchema([
                    ['name' => 'Home', 'url' => route('home')],
                    ['name' => 'Countries We Serve', 'url' => route('countries')],
                ]),
            ],
        ]);
    }

    public function sectors(SeoService $seo): View
    {
        $sectors = Sector::published()->get();

        return view('public.sectors', [
            'sectors' => $sectors,
            'schemas' => [
                $seo->breadcrumbSchema([
                    ['name' => 'Home', 'url' => route('home')],
                    ['name' => 'Sectors We Reach', 'url' => route('sectors')],
                ]),
            ],
        ]);
    }

    public function gallery(Request $request, SeoService $seo): View
    {
        $category = $request->string('category')->toString();
        $items = GalleryItem::published()
            ->when($category && in_array($category, ['team', 'office', 'events'], true), fn ($q) => $q->where('category', $category))
            ->get();

        return view('public.gallery', [
            'items' => $items,
            'activeCategory' => $category,
            'schemas' => [
                $seo->breadcrumbSchema([
                    ['name' => 'Home', 'url' => route('home')],
                    ['name' => 'Gallery', 'url' => route('gallery')],
                ]),
            ],
        ]);
    }

    public function documents(SeoService $seo): View
    {
        $officialDocs = DocumentItem::published()->where('category', 'official_license')->get();
        $downloads = DocumentItem::published()->whereIn('category', ['download', 'demand_letter'])->get();

        return view('public.documents', [
            'officialDocs' => $officialDocs,
            'downloads' => $downloads,
            'schemas' => [
                $seo->breadcrumbSchema([
                    ['name' => 'Home', 'url' => route('home')],
                    ['name' => 'Brochure & Documents', 'url' => route('documents')],
                ]),
            ],
        ]);
    }

    public function vacancies(Request $request, SeoService $seo): View
    {
        $country = $request->string('country')->toString();
        $search = $request->string('q')->trim()->toString();

        $vacancies = JobVacancy::published()
            ->when($country, fn ($q) => $q->where('country', $country))
            ->when($search, function ($q) use ($search): void {
                $q->where(function ($sub) use ($search): void {
                    $sub->where('title', 'like', "%{$search}%")
                        ->orWhere('category', 'like', "%{$search}%")
                        ->orWhere('company_name', 'like', "%{$search}%");
                });
            })
            ->latest()
            ->paginate(9)
            ->withQueryString();

        $countries = JobVacancy::published()->distinct()->pluck('country');

        return view('public.vacancies.index', [
            'vacancies' => $vacancies,
            'countries' => $countries,
            'activeCountry' => $country,
            'search' => $search,
            'schemas' => [
                $seo->breadcrumbSchema([
                    ['name' => 'Home', 'url' => route('home')],
                    ['name' => 'Job Vacancies', 'url' => route('vacancies.index')],
                ]),
            ],
        ]);
    }

    public function showVacancy(string $slug, SeoService $seo): View
    {
        $vacancy = JobVacancy::published()->where('slug', $slug)->firstOrFail();

        return view('public.vacancies.show', [
            'vacancy' => $vacancy,
            'schemas' => [
                $seo->breadcrumbSchema([
                    ['name' => 'Home', 'url' => route('home')],
                    ['name' => 'Job Vacancies', 'url' => route('vacancies.index')],
                    ['name' => $vacancy->title, 'url' => route('vacancies.show', $vacancy->slug)],
                ]),
                $seo->jobPostingSchema($vacancy),
            ],
        ]);
    }

    public function showPage(string $slug, SeoService $seo): View
    {
        $page = Page::published()->where('slug', $slug)->firstOrFail();

        return view('public.page', [
            'page' => $page,
            'schemas' => [
                $seo->breadcrumbSchema([
                    ['name' => 'Home', 'url' => route('home')],
                    ['name' => $page->title, 'url' => route('pages.show', $page->slug)],
                ]),
            ],
        ]);
    }

    public function privacy(SeoService $seo): View
    {
        $page = Page::published()->where('slug', 'privacy-policy')->first();

        return view('public.privacy', [
            'page' => $page,
            'schemas' => [
                $seo->breadcrumbSchema([
                    ['name' => 'Home', 'url' => route('home')],
                    ['name' => 'Privacy & Policy', 'url' => route('privacy')],
                ]),
            ],
        ]);
    }
}
