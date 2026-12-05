<?php

namespace App\Http\Controllers\Portal;

use App\Http\Controllers\Controller;
use App\Services\ActivityLogger;
use App\Services\FileUploadService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

class ProfileController extends Controller
{
    public function edit(Request $request): View
    {
        return view('portal.profile.edit', [
            'user' => $request->user(),
        ]);
    }

    public function update(Request $request, FileUploadService $files, ActivityLogger $logger): RedirectResponse
    {
        $user = $request->user();

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:150', Rule::unique('users', 'email')->ignore($user->id)],
            'phone' => ['required', 'string', 'max:30', Rule::unique('users', 'phone')->ignore($user->id)],
            'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            'current_password' => ['nullable', 'required_with:new_password', 'current_password'],
            'new_password' => ['nullable', 'confirmed', Password::defaults()],
        ]);

        $updateData = [
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'],
        ];

        if ($request->hasFile('photo')) {
            $updateData['photo'] = $files->storeImage($request->file('photo'), 'users', $user->photo, 600);
        }

        if (! empty($validated['new_password'])) {
            $updateData['password'] = Hash::make($validated['new_password']);
            $updateData['must_change_password'] = false;
        }

        $user->update($updateData);
        $logger->log('profile.updated', "{$user->name} updated their account profile.", $user);

        return back()->with('success', 'Your profile and settings have been updated.');
    }

    public function showForcePassword(Request $request): View|RedirectResponse
    {
        if (! $request->user()->must_change_password) {
            return redirect($request->user()->dashboardRoute());
        }

        return view('portal.profile.force-password');
    }

    public function updateForcePassword(Request $request, ActivityLogger $logger): RedirectResponse
    {
        $user = $request->user();

        $validated = $request->validate([
            'password' => ['required', 'confirmed', Password::defaults()],
        ]);

        if (Hash::check($validated['password'], $user->password)) {
            return back()->withErrors(['password' => 'Your new password must differ from your temporary password.']);
        }

        $user->update([
            'password' => Hash::make($validated['password']),
            'must_change_password' => false,
        ]);

        $logger->log('auth.first_login_password_changed', "{$user->name} completed mandatory first-login password change.", $user);

        return redirect($user->dashboardRoute())->with('success', 'Password updated successfully. Welcome to the portal!');
    }
}
