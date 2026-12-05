<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\PageRequest;
use App\Models\Page;
use App\Services\ActivityLogger;
use App\Services\HtmlSanitizer;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Str;
use Illuminate\View\View;

class PageController extends Controller
{
    public function index(): View
    {
        $pages = Page::query()->orderBy('sort_order')->latest()->paginate(15);

        return view('admin.pages.index', compact('pages'));
    }

    public function create(): View
    {
        return view('admin.pages.form', ['page' => new Page(['is_published' => true])]);
    }

    public function store(PageRequest $request, HtmlSanitizer $sanitizer, ActivityLogger $logger): RedirectResponse
    {
        $data = $request->validated();
        $data['slug'] = ! empty($data['slug']) ? $data['slug'] : Str::slug($data['title']);
        $data['content'] = $sanitizer->clean($data['content'] ?? null);
        $data['is_published'] = $request->boolean('is_published');
        $data['sort_order'] = $data['sort_order'] ?? 0;

        $page = Page::query()->create($data);
        $logger->log('page.created', "Created page: {$page->title}", $page);

        return redirect()->route('admin.pages.index')->with('success', 'Page created successfully.');
    }

    public function edit(Page $page): View
    {
        return view('admin.pages.form', compact('page'));
    }

    public function update(PageRequest $request, Page $page, HtmlSanitizer $sanitizer, ActivityLogger $logger): RedirectResponse
    {
        $data = $request->validated();
        $data['slug'] = $page->is_system ? $page->slug : (! empty($data['slug']) ? $data['slug'] : Str::slug($data['title']));
        $data['content'] = $sanitizer->clean($data['content'] ?? null);
        $data['is_published'] = $request->boolean('is_published');

        $page->update($data);
        $logger->log('page.updated', "Updated page: {$page->title}", $page);

        return redirect()->route('admin.pages.index')->with('success', 'Page updated successfully.');
    }

    public function togglePublish(Page $page, ActivityLogger $logger): RedirectResponse
    {
        $page->update(['is_published' => ! $page->is_published]);
        $state = $page->is_published ? 'published' : 'unpublished';
        $logger->log("page.{$state}", "Page {$page->title} {$state}.", $page);

        return back()->with('success', "Page {$state}.");
    }

    public function destroy(Page $page, ActivityLogger $logger): RedirectResponse
    {
        if ($page->is_system) {
            return back()->withErrors(['page' => 'System pages cannot be deleted; you can unpublish or edit them instead.']);
        }

        $title = $page->title;
        $page->delete();
        $logger->log('page.deleted', "Deleted page: {$title}");

        return redirect()->route('admin.pages.index')->with('success', 'Page deleted.');
    }
}
