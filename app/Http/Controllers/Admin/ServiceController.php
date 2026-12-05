<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\ServiceRequest;
use App\Models\Service;
use App\Services\ActivityLogger;
use App\Services\FileUploadService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Str;
use Illuminate\View\View;

class ServiceController extends Controller
{
    public function index(): View
    {
        $services = Service::query()->orderBy('sort_order')->paginate(15);

        return view('admin.services.index', compact('services'));
    }

    public function create(): View
    {
        return view('admin.services.form', ['service' => new Service(['is_published' => true, 'is_featured' => true])]);
    }

    public function store(ServiceRequest $request, FileUploadService $files, ActivityLogger $logger): RedirectResponse
    {
        $data = $request->validated();
        $data['slug'] = ! empty($data['slug']) ? $data['slug'] : Str::slug($data['title']);
        $data['is_featured'] = $request->boolean('is_featured');
        $data['is_published'] = $request->boolean('is_published');
        $data['sort_order'] = $data['sort_order'] ?? 0;

        if ($request->hasFile('image')) {
            $data['image'] = $files->storeImage($request->file('image'), 'services', null, 800);
        }

        $service = Service::query()->create($data);
        $logger->log('service.created', "Added service: {$service->title}", $service);

        return redirect()->route('admin.services.index')->with('success', 'Service added successfully.');
    }

    public function edit(Service $service): View
    {
        return view('admin.services.form', compact('service'));
    }

    public function update(ServiceRequest $request, Service $service, FileUploadService $files, ActivityLogger $logger): RedirectResponse
    {
        $data = $request->validated();
        $data['slug'] = ! empty($data['slug']) ? $data['slug'] : Str::slug($data['title']);
        $data['is_featured'] = $request->boolean('is_featured');
        $data['is_published'] = $request->boolean('is_published');

        if ($request->hasFile('image')) {
            $data['image'] = $files->storeImage($request->file('image'), 'services', $service->image, 800);
        } else {
            unset($data['image']);
        }

        $service->update($data);
        $logger->log('service.updated', "Updated service: {$service->title}", $service);

        return redirect()->route('admin.services.index')->with('success', 'Service updated successfully.');
    }

    public function destroy(Service $service, FileUploadService $files, ActivityLogger $logger): RedirectResponse
    {
        $title = $service->title;
        $files->delete('services', $service->image);
        $service->delete();
        $logger->log('service.deleted', "Deleted service: {$title}");

        return redirect()->route('admin.services.index')->with('success', 'Service removed.');
    }
}
