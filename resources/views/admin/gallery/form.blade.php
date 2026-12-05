<x-layouts.admin :title="$item->exists ? 'Edit Gallery Photo' : 'Upload Gallery Photo'">
    <div class="phr-card p-6 sm:p-8 max-w-2xl">
        <form method="POST"
              action="{{ $item->exists ? route('admin.gallery.update', $item) : route('admin.gallery.store') }}"
              enctype="multipart/form-data"
              class="space-y-4">
            @csrf
            @if($item->exists) @method('PUT') @endif

            <div>
                <label for="title" class="block text-sm font-semibold mb-1.5">Title *</label>
                <input id="title" type="text" name="title" value="{{ old('title', $item->title) }}" required
                       class="w-full rounded-xl border border-[var(--phr-border-strong)] bg-[var(--phr-bg)] px-3.5 py-2.5 text-sm">
            </div>
            <div>
                <label for="caption" class="block text-sm font-semibold mb-1.5">Caption</label>
                <input id="caption" type="text" name="caption" value="{{ old('caption', $item->caption) }}"
                       class="w-full rounded-xl border border-[var(--phr-border-strong)] bg-[var(--phr-bg)] px-3.5 py-2.5 text-sm">
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="category" class="block text-sm font-semibold mb-1.5">Category *</label>
                    <select id="category" name="category" required class="w-full rounded-xl border border-[var(--phr-border-strong)] bg-[var(--phr-bg)] px-3.5 py-2.5 text-sm">
                        <option value="team" @selected(old('category', $item->category) === 'team')>Team</option>
                        <option value="office" @selected(old('category', $item->category) === 'office')>Office</option>
                        <option value="events" @selected(old('category', $item->category) === 'events')>Events</option>
                    </select>
                </div>
                <div>
                    <label for="sort_order" class="block text-sm font-semibold mb-1.5">Sort Order</label>
                    <input id="sort_order" type="number" name="sort_order" value="{{ old('sort_order', $item->sort_order ?? 0) }}"
                           class="w-full rounded-xl border border-[var(--phr-border-strong)] bg-[var(--phr-bg)] px-3.5 py-2.5 text-sm">
                </div>
            </div>

            <div>
                <label for="image" class="block text-sm font-semibold mb-1.5">Image File (max 15MB) {{ $item->exists ? '(optional)' : '*' }}</label>
                @if($item->exists && $item->image)
                    <div class="mb-2 flex items-center gap-3 rounded-xl border border-[var(--phr-border)] bg-[var(--phr-bg)] p-2">
                        <img src="{{ $item->imageUrl() }}" alt="{{ $item->title }}" class="h-16 w-24 rounded-lg object-cover border border-emerald-500/40">
                        <span class="text-xs text-[var(--phr-text-muted)]">Current gallery image</span>
                    </div>
                @endif
                <input id="image" type="file" name="image" accept=".jpg,.jpeg,.png,.webp" {{ $item->exists ? '' : 'required' }}
                       class="w-full rounded-xl border border-[var(--phr-border-strong)] bg-[var(--phr-bg)] px-3.5 py-2 text-sm">
            </div>

            <label class="flex items-center gap-2 text-sm font-semibold">
                <input type="checkbox" name="is_published" value="1" @checked(old('is_published', $item->is_published))> Published
            </label>

            <div class="flex items-center gap-3 pt-2">
                <button type="submit" class="phr-btn-primary px-7 py-2.5 text-sm">{{ $item->exists ? 'Update' : 'Upload' }}</button>
                <a href="{{ route('admin.gallery.index') }}" class="text-sm font-semibold text-[var(--phr-text-muted)] hover:underline">Cancel</a>
            </div>
        </form>
    </div>
</x-layouts.admin>
