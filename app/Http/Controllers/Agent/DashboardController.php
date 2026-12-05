<?php

namespace App\Http\Controllers\Agent;

use App\Http\Controllers\Controller;
use App\Models\Candidate;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();

        $candidates = Candidate::query()
            ->where('user_id', $user->id)
            ->latest()
            ->paginate(15);

        $totalCount = Candidate::query()->where('user_id', $user->id)->count();
        $deployedCount = Candidate::query()
            ->where('user_id', $user->id)
            ->where('stage', 'Deployed')
            ->count();

        return view('agent.dashboard', [
            'user' => $user,
            'candidates' => $candidates,
            'totalCount' => $totalCount,
            'deployedCount' => $deployedCount,
        ]);
    }
}
