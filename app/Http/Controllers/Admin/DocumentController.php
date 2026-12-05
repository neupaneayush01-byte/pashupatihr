<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\DocumentItemRequest;
use App\Models\DocumentItem;
use App\Services\ActivityLogger;
use App\Services\FileUploadService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Str;
use Illuminate\View\View;

class DocumentController extends Controller
{
    public function index(): View
    {
        $documents = DocumentItem::query()->orderBy('sort_order')->latest()->paginate(15);

        return view('admin.documents.index', compact('documents'));
    }

    public function create(): View
    {
        return view('admin.documents.form', ['document' => new DocumentItem(['category' => 'official_license', 'is_published' => true])]);
    }

    public function store(DocumentItemRequest $request, FileUploadService $files, ActivityLogger $logger): RedirectResponse
    {
        $data = $request->validated();
        $stored = $files->storeDocument($request->file('file'), 'documents');
        $data['slug'] = Str::slug($data['title']).'-'.Str::random(4);
        $data['file_path'] = $stored['filename'];
        $data['file_type'] = $stored['extension'];
        $data['is_published'] = $request->boolean('is_published');
        $data['sort_order'] = $data['sort_order'] ?? 0;

        $document = DocumentItem::query()->create($data);
        $logger->log('document.created', "Uploaded document: {$document->title}", $document);

        return redirect()->route('admin.documents.index')->with('success', 'Document uploaded.');
    }

    public function edit(DocumentItem $document): View
    {
        return view('admin.documents.form', compact('document'));
    }

    public function update(DocumentItemRequest $request, DocumentItem $document, FileUploadService $files, ActivityLogger $logger): RedirectResponse
    {
        $data = $request->validated();
        $data['is_published'] = $request->boolean('is_published');

        if ($request->hasFile('file')) {
            $stored = $files->storeDocument($request->file('file'), 'documents', $document->file_path);
            $data['file_path'] = $stored['filename'];
            $data['file_type'] = $stored['extension'];
        }

        $document->update($data);
        $logger->log('document.updated', "Updated document: {$document->title}", $document);

        return redirect()->route('admin.documents.index')->with('success', 'Document updated.');
    }

    public function destroy(DocumentItem $document, FileUploadService $files, ActivityLogger $logger): RedirectResponse
    {
        $title = $document->title;
        $files->delete('documents', $document->file_path);
        $document->delete();
        $logger->log('document.deleted', "Deleted document: {$title}");

        return redirect()->route('admin.documents.index')->with('success', 'Document removed.');
    }
}
