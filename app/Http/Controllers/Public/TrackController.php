<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Services\CandidateTrackingService;
use App\Services\SeoService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TrackController extends Controller
{
    public function index(Request $request, CandidateTrackingService $tracker, SeoService $seo): View
    {
        $passport = trim((string) ($request->input('passport') ?? ''));
        $candidate = null;
        $searched = false;

        if ($request->isMethod('post') || $request->has('passport')) {
            $request->validate([
                'passport' => ['required', 'string', 'max:50'],
            ]);
            $searched = true;
            $candidate = $tracker->findByPassport($passport);
        }

        return view('public.track', [
            'passport' => $passport,
            'candidate' => $candidate,
            'searched' => $searched,
            'schemas' => [
                $seo->breadcrumbSchema([
                    ['name' => 'Home', 'url' => route('home')],
                    ['name' => 'Track CV Status', 'url' => route('track')],
                ]),
            ],
        ]);
    }
}
