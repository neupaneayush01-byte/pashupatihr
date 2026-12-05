<x-layouts.admin :title="$document->exists ? 'Edit Document' : 'Upload Document'">
    <div class="phr-card p-6 sm:p-8 max-w-2xl">
        <form method="POST"
              action="{{ $document->exists ? route('admin.documents.update', $document) : route('admin.documents.store') }}"
              enctype="multipart/form-data"
              class="space-y-4">
            @csrf
            @if($document->exists) @method('PUT') @endif

            <div>
                <label for="title" class="block text-sm font-semibold mb-1.5">Document Title *</label>
                <input id="title" type="text" name="title" value="{{ old('title', $document->title) }}" required
                       class="w-full rounded-xl border border-[var(--phr-border-strong)] bg-[var(--phr-bg)] px-3.5 py-2.5 text-sm">
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="category" class="block text-sm font-semibold mb-1.5">Category *</label>
                    <select id="category" name="category" required class="w-full rounded-xl border border-[var(--phr-border-strong)] bg-[var(--phr-bg)] px-3.5 py-2.5 text-sm">
                        <option value="official_license" @selected(old('category', $document->category) === 'official_license')>Official License / Scan</option>
                        <option value="download" @selected(old('category', $document->category) === 'download')>Company Brochure / Download</option>
                        <option value="demand_letter" @selected(old('category', $document->category) === 'demand_letter')>Demand Letter</option>
                    </select>
                </div>
                <div>
                    <label for="sort_order" class="block text-sm font-semibold mb-1.5">Sort Order</label>
                    <input id="sort_order" type="number" name="sort_order" value="{{ old('sort_order', $document->sort_order ?? 0) }}"
                           class="w-full rounded-xl border border-[var(--phr-border-strong)] bg-[var(--phr-bg)] px-3.5 py-2.5 text-sm">
                </div>
            </div>
            <div>
                <label for="description" class="block text-sm font-semibold mb-1.5">Description</label>
                <input id="description" type="text" name="description" value="{{ old('description', $document->description) }}"
                       class="w-full rounded-xl border border-[var(--phr-border-strong)] bg-[var(--phr-bg)] px-3.5 py-2.5 text-sm">
            </div>
            <div>
                <label for="file" class="block text-sm font-semibold mb-1.5">File (PDF, DOC, DOCX, JPG, PNG, WebP) {{ $document->exists ? '(optional)' : '*' }}</label>
                @if($document->exists && $document->file_path)
                    <div class="mb-2 flex items-center justify-between rounded-xl border border-[var(--phr-border)] bg-[var(--phr-bg)] px-3 py-2 text-xs">
                        <span class="text-[var(--phr-text-muted)]">Saved file: <strong>{{ $document->file_path }}</strong></span>
                        <a href="{{ $document->fileUrl() }}" target="_blank" class="font-semibold text-[var(--phr-primary)] hover:underline">View Current</a>
                    </div>
                @endif
                <input id="file" type="file" name="file" accept=".pdf,.doc,.docx,.jpg,.jpeg,.png,.webp" {{ $document->exists ? '' : 'required' }}
                       class="w-full rounded-xl border border-[var(--phr-border-strong)] bg-[var(--phr-bg)] px-3.5 py-2 text-sm">
            </div>

            <label class="flex items-center gap-2 text-sm font-semibold">
                <input type="checkbox" name="is_published" value="1" @checked(old('is_published', $document->is_published))> Published
            </label>

            <div class="flex items-center gap-3 pt-2">
                <button type="submit" class="phr-btn-primary px-7 py-2.5 text-sm">{{ $document->exists ? 'Update' : 'Upload' }}</button>
                <a href="{{ route('admin.documents.index') }}" class="text-sm font-semibold text-[var(--phr-text-muted)] hover:underline">Cancel</a>
            </div>
        </form>
    </div>
</x-layouts.admin>
