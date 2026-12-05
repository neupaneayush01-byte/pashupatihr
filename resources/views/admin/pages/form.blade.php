<x-layouts.admin :title="$page->exists ? 'Edit Page' : 'Create Page'">
    <div class="phr-card p-6 sm:p-8 max-w-4xl">
        <form method="POST" action="{{ $page->exists ? route('admin.pages.update', $page) : route('admin.pages.store') }}" class="space-y-5">
            @csrf
            @if($page->exists) @method('PUT') @endif

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label for="title" class="block text-sm font-semibold mb-1.5">Page Title *</label>
                    <input id="title" type="text" name="title" value="{{ old('title', $page->title) }}" required
                           class="w-full rounded-xl border border-[var(--phr-border-strong)] bg-[var(--phr-bg)] px-3.5 py-2.5 text-sm">
                </div>
                <div>
                    <label for="slug" class="block text-sm font-semibold mb-1.5">URL Slug</label>
                    <input id="slug" type="text" name="slug" value="{{ old('slug', $page->slug) }}" {{ $page->is_system ? 'readonly' : '' }}
                           placeholder="auto-generated-from-title"
                           class="w-full rounded-xl border border-[var(--phr-border-strong)] bg-[var(--phr-bg)] px-3.5 py-2.5 text-sm">
                </div>
            </div>

            <div>
                <label for="subtitle" class="block text-sm font-semibold mb-1.5">Subtitle</label>
                <input id="subtitle" type="text" name="subtitle" value="{{ old('subtitle', $page->subtitle) }}"
                       class="w-full rounded-xl border border-[var(--phr-border-strong)] bg-[var(--phr-bg)] px-3.5 py-2.5 text-sm">
            </div>

            <div>
                <label for="content" class="block text-sm font-semibold mb-1.5">Page Content (HTML supported)</label>
                <textarea id="content" name="content" rows="10"
                          class="w-full rounded-xl border border-[var(--phr-border-strong)] bg-[var(--phr-bg)] px-3.5 py-2.5 text-sm font-mono">{{ old('content', $page->content) }}</textarea>
            </div>

            <div class="border-t border-[var(--phr-border)] pt-5 space-y-4">
                <h2 class="text-base font-bold text-[var(--phr-primary)]">SEO Metadata</h2>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label for="meta_title" class="block text-sm font-semibold mb-1.5">Meta Title</label>
                        <input id="meta_title" type="text" name="meta_title" value="{{ old('meta_title', $page->meta_title) }}"
                               class="w-full rounded-xl border border-[var(--phr-border-strong)] bg-[var(--phr-bg)] px-3.5 py-2.5 text-sm">
                    </div>
                    <div>
                        <label for="canonical_url" class="block text-sm font-semibold mb-1.5">Canonical URL (optional)</label>
                        <input id="canonical_url" type="url" name="canonical_url" value="{{ old('canonical_url', $page->canonical_url) }}"
                               class="w-full rounded-xl border border-[var(--phr-border-strong)] bg-[var(--phr-bg)] px-3.5 py-2.5 text-sm">
                    </div>
                </div>
                <div>
                    <label for="meta_description" class="block text-sm font-semibold mb-1.5">Meta Description</label>
                    <textarea id="meta_description" name="meta_description" rows="2"
                              class="w-full rounded-xl border border-[var(--phr-border-strong)] bg-[var(--phr-bg)] px-3.5 py-2.5 text-sm">{{ old('meta_description', $page->meta_description) }}</textarea>
                </div>
            </div>

            <label class="flex items-center gap-2 text-sm font-semibold">
                <input type="checkbox" name="is_published" value="1" @checked(old('is_published', $page->is_published))>
                <span>Published (visible on public website)</span>
            </label>

            <div class="flex items-center gap-3 pt-2">
                <button type="submit" class="phr-btn-primary px-7 py-2.5 text-sm">{{ $page->exists ? 'Update Page' : 'Save Page' }}</button>
                <a href="{{ route('admin.pages.index') }}" class="text-sm font-semibold text-[var(--phr-text-muted)] hover:underline">Cancel</a>
            </div>
        </form>
    </div>
</x-layouts.admin>
