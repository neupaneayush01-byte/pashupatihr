<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\GalleryItemRequest;
use App\Models\GalleryItem;
use App\Services\ActivityLogger;
use App\Services\FileUploadService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class GalleryController extends Controller
{
    public function index(): View
    {
        $items = GalleryItem::query()->orderBy('sort_order')->latest()->paginate(16);

        return view('admin.gallery.index', compact('items'));
    }

    public function create(): View
    {
        return view('admin.gallery.form', ['item' => new GalleryItem(['category' => 'team', 'is_published' => true])]);
    }

    public function store(GalleryItemRequest $request, FileUploadService $files, ActivityLogger $logger): RedirectResponse
    {
        $data = $request->validated();
        $data['is_published'] = $request->boolean('is_published');
        $data['sort_order'] = $data['sort_order'] ?? 0;
        $data['image'] = $files->storeImage($request->file('image'), 'gallery', null, 1400);

        $item = GalleryItem::query()->create($data);
        $logger->log('gallery.created', "Uploaded gallery item: {$item->title}", $item);

        return redirect()->route('admin.gallery.index')->with('success', 'Gallery image uploaded.');
    }

    public function edit(GalleryItem $gallery): View
    {
        return view('admin.gallery.form', ['item' => $gallery]);
    }

    public function update(GalleryItemRequest $request, GalleryItem $gallery, FileUploadService $files, ActivityLogger $logger): RedirectResponse
    {
        $data = $request->validated();
        $data['is_published'] = $request->boolean('is_published');

        if ($request->hasFile('image')) {
            $data['image'] = $files->storeImage($request->file('image'), 'gallery', $gallery->image, 1400);
        } else {
            unset($data['image']);
        }

        $gallery->update($data);
        $logger->log('gallery.updated', "Updated gallery item: {$gallery->title}", $gallery);

        return redirect()->route('admin.gallery.index')->with('success', 'Gallery item updated.');
    }

    public function destroy(GalleryItem $gallery, FileUploadService $files, ActivityLogger $logger): RedirectResponse
    {
        $title = $gallery->title;
        $files->delete('gallery', $gallery->image);
        $gallery->delete();
        $logger->log('gallery.deleted', "Deleted gallery item: {$title}");

        return redirect()->route('admin.gallery.index')->with('success', 'Gallery item deleted.');
    }
}
