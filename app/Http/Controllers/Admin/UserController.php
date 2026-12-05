<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UserRequest;
use App\Models\User;
use App\Services\ActivityLogger;
use App\Services\FileUploadService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;

class UserController extends Controller
{
    public function index(Request $request): View
    {
        $this->authorize('viewAny', User::class);

        $actor = $request->user();
        $allowedRoles = $this->allowedRolesFor($actor);

        $role = $request->string('role')->toString();
        $users = User::query()
            ->when(count($allowedRoles) < count(User::ROLES), fn ($q) => $q->whereIn('role', $allowedRoles))
            ->when($role && in_array($role, $allowedRoles, true), fn ($q) => $q->where('role', $role))
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('admin.users.index', compact('users', 'role', 'allowedRoles'));
    }

    public function create(Request $request): View
    {
        $this->authorize('create', User::class);

        $allowedRoles = $this->allowedRolesFor($request->user());
        $defaultRole = in_array('staff', $allowedRoles, true) && ! in_array('admin', $allowedRoles, true)
            ? 'staff'
            : (in_array('agent', $allowedRoles, true) ? 'agent' : $allowedRoles[0]);

        return view('admin.users.form', [
            'user' => new User(['role' => $defaultRole, 'status' => 'active', 'salary' => 0]),
            'allowedRoles' => $allowedRoles,
        ]);
    }

    public function store(UserRequest $request, FileUploadService $files, ActivityLogger $logger): RedirectResponse
    {
        $this->authorize('create', User::class);

        $actor = $request->user();
        $allowedRoles = $this->allowedRolesFor($actor);

        $data = $request->validated();
        if (! in_array($data['role'], $allowedRoles, true)) {
            $data['role'] = $allowedRoles[0];
        }

        $generatedPin = null;
        if ($data['role'] === 'agent') {
            $rawPin = ! empty($data['agent_pin']) ? (string) $data['agent_pin'] : (string) random_int(100000, 999999);
            $generatedPin = $rawPin;
            $data['agent_pin'] = Hash::make($rawPin);
            $data['password'] = ! empty($data['password']) ? Hash::make($data['password']) : Hash::make(Str::random(32));
            $data['must_change_password'] = false;
        } else {
            unset($data['agent_pin']);
            $data['password'] = Hash::make($data['password']);
            $data['must_change_password'] = true;
        }

        $data['salary'] = $data['salary'] ?? 0;

        if ($request->hasFile('photo')) {
            $data['photo'] = $files->storeImage($request->file('photo'), 'users', null, 600);
        }

        $user = User::query()->create($data);
        $positionNote = $user->position_title ? " - {$user->position_title}" : '';
        $logger->log('user.created', "Created user {$user->name} ({$user->role}{$positionNote})", $user);

        if ($generatedPin) {
            return redirect()->route('admin.users.index')->with('generated_pin', [
                'user' => $user->name,
                'pin' => $generatedPin,
            ])->with('success', "Agent {$user->name} created with PIN login.");
        }

        return redirect()->route('admin.users.index')->with('success', 'User account created. They will be required to change their password on first login.');
    }

    public function edit(Request $request, User $user): View
    {
        $this->authorize('update', $user);

        $allowedRoles = $this->allowedRolesFor($request->user());

        return view('admin.users.form', compact('user', 'allowedRoles'));
    }

    public function update(UserRequest $request, User $user, FileUploadService $files, ActivityLogger $logger): RedirectResponse
    {
        $this->authorize('update', $user);

        $actor = $request->user();
        $allowedRoles = $this->allowedRolesFor($actor);

        $data = $request->validated();
        if (! in_array($data['role'], $allowedRoles, true)) {
            $data['role'] = $user->role;
        }
        if ($user->isOwner()) {
            $data['role'] = 'admin';
            $data['status'] = 'active';
        }

        if ($user->id === $actor->id && $data['status'] === 'inactive') {
            return back()->withErrors(['status' => 'You cannot deactivate your own account.']);
        }

        $updatedPin = null;
        if ($data['role'] === 'agent' && ! empty($data['agent_pin'])) {
            $updatedPin = (string) $data['agent_pin'];
            $data['agent_pin'] = Hash::make($updatedPin);
        } else {
            unset($data['agent_pin']);
        }

        if (! empty($data['password'])) {
            $data['password'] = Hash::make($data['password']);
            $data['must_change_password'] = $user->id !== $actor->id && $data['role'] !== 'agent';
        } else {
            unset($data['password']);
        }

        if ($request->hasFile('photo')) {
            $data['photo'] = $files->storeImage($request->file('photo'), 'users', $user->photo, 600);
        }

        $user->update($data);
        $logger->log('user.updated', "Updated user {$user->name} ({$user->role}, {$user->status})", $user);

        $redirect = redirect()->route('admin.users.index')->with('success', 'User updated successfully.');
        if ($updatedPin) {
            $redirect->with('generated_pin', ['user' => $user->name, 'pin' => $updatedPin]);
        }

        return $redirect;
    }

    public function toggleStatus(Request $request, User $user, ActivityLogger $logger): RedirectResponse
    {
        $this->authorize('update', $user);

        if ($user->id === $request->user()->id || $user->isOwner()) {
            return back()->withErrors(['user' => 'You cannot disable this account.']);
        }

        $newStatus = $user->status === 'active' ? 'inactive' : 'active';
        $user->update(['status' => $newStatus]);
        $logger->log('user.status_toggled', "Set user {$user->name} status to {$newStatus}", $user);

        return back()->with('success', "User account {$newStatus}.");
    }

    public function resetPassword(User $user, ActivityLogger $logger): RedirectResponse
    {
        $this->authorize('update', $user);

        if ($user->isAgent()) {
            $newPin = (string) random_int(100000, 999999);
            $user->update([
                'agent_pin' => Hash::make($newPin),
                'must_change_password' => false,
            ]);
            $logger->log('user.pin_reset', "Reset login PIN for agent {$user->name}", $user);

            return back()->with('generated_pin', [
                'user' => $user->name,
                'pin' => $newPin,
            ]);
        }

        $tempPassword = Str::upper(Str::random(4)).'-'.random_int(1000, 9999).'-'.Str::lower(Str::random(4));
        $user->update([
            'password' => Hash::make($tempPassword),
            'must_change_password' => true,
        ]);
        $logger->log('user.password_reset', "Reset password for {$user->name}", $user);

        return back()->with('temp_password', [
            'user' => $user->name,
            'password' => $tempPassword,
        ]);
    }

    public function destroy(User $user, FileUploadService $files, ActivityLogger $logger): RedirectResponse
    {
        $this->authorize('delete', $user);

        $name = $user->name;
        $files->delete('users', $user->photo);

        // Hard delete candidate photos/dossiers owned by this user before cascade DB deletion
        $user->load('candidates');
        foreach ($user->candidates as $candidate) {
            $files->delete('candidates', $candidate->photo);
            foreach ($candidate->dossier_files ?? [] as $meta) {
                if (! empty($meta['path']) && Storage::disk('local')->exists($meta['path'])) {
                    Storage::disk('local')->delete($meta['path']);
                }
            }
        }

        $user->delete();
        $logger->log('user.deleted', "Deleted user {$name}");

        return redirect()->route('admin.users.index')->with('success', 'User permanently deleted from database.');
    }

    /**
     * @return list<string>
     */
    private function allowedRolesFor(User $actor): array
    {
        if ($actor->isOwner() || $actor->hasPermission('users')) {
            return User::ROLES;
        }

        $roles = [];
        if ($actor->hasPermission('create_staff_roles')) {
            $roles[] = 'staff';
        }
        if ($actor->hasPermission('create_agents_only')) {
            $roles[] = 'agent';
        }

        return $roles ?: ['agent'];
    }
}
