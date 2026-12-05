<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\LeadershipMemberRequest;
use App\Models\LeadershipMember;
use App\Services\ActivityLogger;
use App\Services\FileUploadService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class LeadershipController extends Controller
{
    public function index(): View
    {
        $members = LeadershipMember::query()->orderBy('sort_order')->paginate(15);

        return view('admin.leadership.index', compact('members'));
    }

    public function create(): View
    {
        return view('admin.leadership.form', ['member' => new LeadershipMember(['role_group' => 'board', 'is_published' => true])]);
    }

    public function store(LeadershipMemberRequest $request, FileUploadService $files, ActivityLogger $logger): RedirectResponse
    {
        $data = $request->validated();
        $data['is_published'] = $request->boolean('is_published');
        $data['sort_order'] = $data['sort_order'] ?? 0;

        if ($request->hasFile('photo')) {
            $data['photo'] = $files->storeImage($request->file('photo'), 'leadership', null, 900);
        }

        $member = LeadershipMember::query()->create($data);
        $logger->log('leadership.created', "Added leadership profile: {$member->name}", $member);

        return redirect()->route('admin.leadership.index')->with('success', 'Leadership profile added.');
    }

    public function edit(LeadershipMember $leadership): View
    {
        return view('admin.leadership.form', ['member' => $leadership]);
    }

    public function update(LeadershipMemberRequest $request, LeadershipMember $leadership, FileUploadService $files, ActivityLogger $logger): RedirectResponse
    {
        $data = $request->validated();
        $data['is_published'] = $request->boolean('is_published');

        if ($request->hasFile('photo')) {
            $data['photo'] = $files->storeImage($request->file('photo'), 'leadership', $leadership->photo, 900);
        } else {
            unset($data['photo']);
        }

        $leadership->update($data);
        $logger->log('leadership.updated', "Updated leadership profile: {$leadership->name}", $leadership);

        return redirect()->route('admin.leadership.index')->with('success', 'Leadership profile updated.');
    }

    public function destroy(LeadershipMember $leadership, FileUploadService $files, ActivityLogger $logger): RedirectResponse
    {
        $name = $leadership->name;
        $files->delete('leadership', $leadership->photo);
        $leadership->delete();
        $logger->log('leadership.deleted', "Deleted leadership profile: {$name}");

        return redirect()->route('admin.leadership.index')->with('success', 'Leadership profile removed.');
    }
}
