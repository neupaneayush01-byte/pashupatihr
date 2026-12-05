<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\JobVacancy;
use App\Models\Page;
use Illuminate\Http\Response;

class SeoController extends Controller
{
    public function sitemap(): Response
    {
        $staticUrls = [
            ['loc' => route('home'), 'priority' => '1.0', 'changefreq' => 'weekly'],
            ['loc' => route('about'), 'priority' => '0.9', 'changefreq' => 'monthly'],
            ['loc' => route('vision-mission'), 'priority' => '0.8', 'changefreq' => 'monthly'],
            ['loc' => route('board-messages'), 'priority' => '0.8', 'changefreq' => 'monthly'],
            ['loc' => route('team'), 'priority' => '0.8', 'changefreq' => 'monthly'],
            ['loc' => route('services'), 'priority' => '0.9', 'changefreq' => 'monthly'],
            ['loc' => route('countries'), 'priority' => '0.9', 'changefreq' => 'monthly'],
            ['loc' => route('sectors'), 'priority' => '0.8', 'changefreq' => 'monthly'],
            ['loc' => route('vacancies.index'), 'priority' => '0.9', 'changefreq' => 'daily'],
            ['loc' => route('gallery'), 'priority' => '0.7', 'changefreq' => 'monthly'],
            ['loc' => route('documents'), 'priority' => '0.8', 'changefreq' => 'monthly'],
            ['loc' => route('track'), 'priority' => '0.8', 'changefreq' => 'weekly'],
            ['loc' => route('contact'), 'priority' => '0.9', 'changefreq' => 'monthly'],
            ['loc' => route('privacy'), 'priority' => '0.6', 'changefreq' => 'yearly'],
        ];

        $vacancies = JobVacancy::published()->select(['slug', 'updated_at'])->get();
        $pages = Page::published()->where('is_system', false)->select(['slug', 'updated_at'])->get();

        return response()
            ->view('public.sitemap', compact('staticUrls', 'vacancies', 'pages'))
            ->header('Content-Type', 'application/xml; charset=utf-8');
    }

    public function robots(): Response
    {
        $lines = [
            'User-agent: *',
            'Allow: /',
            'Disallow: /portal',
            'Disallow: /login',
            'Disallow: /verify-otp',
            'Sitemap: '.route('sitemap'),
        ];

        return response(implode("\n", $lines)."\n", 200)
            ->header('Content-Type', 'text/plain; charset=utf-8');
    }
}
