<x-layouts.admin :title="$service->exists ? 'Edit Service' : 'Add Service'">
    <div class="phr-card p-6 sm:p-8 max-w-3xl">
        <form method="POST"
              action="{{ $service->exists ? route('admin.services.update', $service) : route('admin.services.store') }}"
              enctype="multipart/form-data"
              class="space-y-4">
            @csrf
            @if($service->exists) @method('PUT') @endif

            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div class="md:col-span-2">
                    <label for="title" class="block text-sm font-semibold mb-1.5">Service Title *</label>
                    <input id="title" type="text" name="title" value="{{ old('title', $service->title) }}" required
                           class="w-full rounded-xl border border-[var(--phr-border-strong)] bg-[var(--phr-bg)] px-3.5 py-2.5 text-sm">
                </div>
                <div>
                    <label for="sort_order" class="block text-sm font-semibold mb-1.5">Sort Order</label>
                    <input id="sort_order" type="number" name="sort_order" value="{{ old('sort_order', $service->sort_order ?? 0) }}"
                           class="w-full rounded-xl border border-[var(--phr-border-strong)] bg-[var(--phr-bg)] px-3.5 py-2.5 text-sm">
                </div>
            </div>

            <div>
                <label for="short_description" class="block text-sm font-semibold mb-1.5">Short Summary *</label>
                <textarea id="short_description" name="short_description" rows="2" required
                          class="w-full rounded-xl border border-[var(--phr-border-strong)] bg-[var(--phr-bg)] px-3.5 py-2.5 text-sm">{{ old('short_description', $service->short_description) }}</textarea>
            </div>

            <div>
                <label for="description" class="block text-sm font-semibold mb-1.5">Full Description</label>
                <textarea id="description" name="description" rows="4"
                          class="w-full rounded-xl border border-[var(--phr-border-strong)] bg-[var(--phr-bg)] px-3.5 py-2.5 text-sm">{{ old('description', $service->description) }}</textarea>
            </div>

            <div>
                <label for="image" class="block text-sm font-semibold mb-1.5">Icon / Image (max 15MB)</label>
                @if($service->exists && $service->imageUrl())
                    <div class="mb-2 flex items-center gap-3 rounded-xl border border-[var(--phr-border)] bg-[var(--phr-bg)] p-2">
                        <img src="{{ $service->imageUrl() }}" alt="{{ $service->title }}" class="h-14 w-20 rounded-lg object-cover border border-emerald-500/40">
                        <span class="text-xs text-[var(--phr-text-muted)]">Current saved image</span>
                    </div>
                @endif
                <input id="image" type="file" name="image" accept=".jpg,.jpeg,.png,.webp"
                       class="w-full rounded-xl border border-[var(--phr-border-strong)] bg-[var(--phr-bg)] px-3.5 py-2 text-sm">
            </div>

            <div class="flex flex-wrap gap-6 text-sm font-semibold">
                <label class="flex items-center gap-2"><input type="checkbox" name="is_featured" value="1" @checked(old('is_featured', $service->is_featured))> Featured on Homepage</label>
                <label class="flex items-center gap-2"><input type="checkbox" name="is_published" value="1" @checked(old('is_published', $service->is_published))> Published</label>
            </div>

            <div class="flex items-center gap-3 pt-2">
                <button type="submit" class="phr-btn-primary px-7 py-2.5 text-sm">{{ $service->exists ? 'Update Service' : 'Save Service' }}</button>
                <a href="{{ route('admin.services.index') }}" class="text-sm font-semibold text-[var(--phr-text-muted)] hover:underline">Cancel</a>
            </div>
        </form>
    </div>
</x-layouts.admin>
