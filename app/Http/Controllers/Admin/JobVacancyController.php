<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\JobVacancyRequest;
use App\Models\JobVacancy;
use App\Services\ActivityLogger;
use App\Services\FileUploadService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;
use Illuminate\View\View;

class JobVacancyController extends Controller
{
    public function index(Request $request): View
    {
        $status = $request->string('status')->toString();
        $vacancies = JobVacancy::query()
            ->when($status && in_array($status, JobVacancy::STATUSES, true), fn ($q) => $q->where('status', $status))
            ->latest()
            ->paginate(12)
            ->withQueryString();

        return view('admin.vacancies.index', compact('vacancies', 'status'));
    }

    public function create(): View
    {
        return view('admin.vacancies.form', ['vacancy' => new JobVacancy(['status' => 'draft', 'positions_count' => 1])]);
    }

    public function store(JobVacancyRequest $request, FileUploadService $files, ActivityLogger $logger): RedirectResponse
    {
        $data = $request->validated();
        $data['slug'] = $this->uniqueSlug(! empty($data['slug']) ? $data['slug'] : $data['title']);
        $data['is_featured'] = $request->boolean('is_featured');
        $data['created_by'] = $request->user()->id;

        if ($request->hasFile('image')) {
            $data['image'] = $files->storeImage($request->file('image'), 'vacancies');
        }

        $vacancy = JobVacancy::query()->create($data);
        Cache::forget('public_chat_vacancies');
        $logger->log('vacancy.created', "Created vacancy: {$vacancy->title} ({$vacancy->country})", $vacancy);

        return redirect()->route('admin.vacancies.index')->with('success', 'Job vacancy created successfully.');
    }

    public function edit(JobVacancy $vacancy): View
    {
        return view('admin.vacancies.form', compact('vacancy'));
    }

    public function update(JobVacancyRequest $request, JobVacancy $vacancy, FileUploadService $files, ActivityLogger $logger): RedirectResponse
    {
        $data = $request->validated();
        $data['slug'] = $this->uniqueSlug(! empty($data['slug']) ? $data['slug'] : $data['title'], $vacancy->id);
        $data['is_featured'] = $request->boolean('is_featured');

        if ($request->hasFile('image')) {
            $data['image'] = $files->storeImage($request->file('image'), 'vacancies', $vacancy->image);
        } else {
            unset($data['image']);
        }

        $vacancy->update($data);
        Cache::forget('public_chat_vacancies');
        $logger->log('vacancy.updated', "Updated vacancy: {$vacancy->title}", $vacancy);

        return redirect()->route('admin.vacancies.index')->with('success', 'Job vacancy updated successfully.');
    }

    public function togglePublish(JobVacancy $vacancy, ActivityLogger $logger): RedirectResponse
    {
        $newStatus = $vacancy->status === 'published' ? 'draft' : 'published';
        $vacancy->update(['status' => $newStatus]);
        Cache::forget('public_chat_vacancies');
        $logger->log('vacancy.status_changed', "Vacancy {$vacancy->title} set to {$newStatus}.", $vacancy);

        return back()->with('success', "Vacancy status updated to {$newStatus}.");
    }

    public function destroy(JobVacancy $vacancy, FileUploadService $files, ActivityLogger $logger): RedirectResponse
    {
        $title = $vacancy->title;
        $files->delete('vacancies', $vacancy->image);
        $vacancy->delete();
        Cache::forget('public_chat_vacancies');
        $logger->log('vacancy.deleted', "Deleted vacancy: {$title}");

        return redirect()->route('admin.vacancies.index')->with('success', 'Job vacancy deleted.');
    }

    private function uniqueSlug(string $source, ?int $ignoreId = null): string
    {
        $base = Str::slug($source) ?: 'vacancy';
        $slug = $base;
        $counter = 2;

        while (JobVacancy::query()
            ->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))
            ->where('slug', $slug)
            ->exists()) {
            $slug = $base.'-'.$counter++;
        }

        return $slug;
    }
}
