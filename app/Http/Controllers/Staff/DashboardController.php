<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use App\Models\Candidate;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        $totalCandidates = Candidate::query()->count();
        $pendingReview = Candidate::query()
            ->whereIn('stage', ['New', 'Interview', 'Approved', 'Final Approval'])
            ->count();

        $recentCandidates = Candidate::query()
            ->with('agent')
            ->latest()
            ->take(5)
            ->get();

        $shramReady = Candidate::query()
            ->with('agent')
            ->where('shram_ready', 'Yes')
            ->latest('updated_at')
            ->get();

        $ticketed = Candidate::query()
            ->with('agent')
            ->where('stage', 'Ticketed')
            ->latest('updated_at')
            ->get();

        return view('staff.dashboard', [
            'user' => $request->user(),
            'totalCandidates' => $totalCandidates,
            'pendingReview' => $pendingReview,
            'recentCandidates' => $recentCandidates,
            'shramReady' => $shramReady,
            'ticketed' => $ticketed,
        ]);
    }
}
