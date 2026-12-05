<?php

namespace App\Http\Controllers\Portal;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\ActivityLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PermissionController extends Controller
{
    public function index(Request $request): View
    {
        abort_unless($request->user()->isOwner(), 403, 'Only the Owner can manage portal permissions.');

        $users = User::query()
            ->where('is_owner', false)
            ->where('email', '!=', 'cao.ayushneupane@gmail.com')
            ->orderBy('role')
            ->orderBy('name')
            ->get();

        $modules = User::PERMISSIONS;

        return view('portal.permissions.index', compact('users', 'modules'));
    }

    public function update(Request $request, ActivityLogger $logger): RedirectResponse
    {
        abort_unless($request->user()->isOwner(), 403, 'Only the Owner can modify portal permissions.');

        $submitted = $request->input('permissions', []);
        $users = User::query()
            ->where('is_owner', false)
            ->where('email', '!=', 'cao.ayushneupane@gmail.com')
            ->get();

        foreach ($users as $user) {
            $userPerms = [];
            foreach (array_keys(User::PERMISSIONS) as $permKey) {
                $userPerms[$permKey] = isset($submitted[$user->id][$permKey]);
            }
            $user->update(['permissions' => $userPerms]);
        }

        $logger->log('permissions.updated', 'Owner updated granular user portal permissions.');

        return back()->with('success', 'Portal permissions saved successfully.');
    }
}
