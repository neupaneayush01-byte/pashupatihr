<x-layouts.admin :title="$country->exists ? 'Edit Country' : 'Add Destination Country'">
    <div class="phr-card p-6 sm:p-8 max-w-2xl">
        <form method="POST"
              action="{{ $country->exists ? route('admin.countries.update', $country) : route('admin.countries.store') }}"
              class="space-y-4">
            @csrf
            @if($country->exists) @method('PUT') @endif

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="name" class="block text-sm font-semibold mb-1.5">Country Name *</label>
                    <input id="name" type="text" name="name" value="{{ old('name', $country->name) }}" required
                           class="w-full rounded-xl border border-[var(--phr-border-strong)] bg-[var(--phr-bg)] px-3.5 py-2.5 text-sm">
                </div>
                <div>
                    <label for="iso_code" class="block text-sm font-semibold mb-1.5">2-Letter ISO Code (for Flag SVG) *</label>
                    <input id="iso_code" type="text" name="iso_code" value="{{ old('iso_code', $country->iso_code) }}" required maxlength="10" placeholder="sa, qa, ae, kw, om, my, jp"
                           class="w-full rounded-xl border border-[var(--phr-border-strong)] bg-[var(--phr-bg)] px-3.5 py-2.5 text-sm uppercase">
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="slug" class="block text-sm font-semibold mb-1.5">URL Slug (optional)</label>
                    <input id="slug" type="text" name="slug" value="{{ old('slug', $country->slug) }}"
                           class="w-full rounded-xl border border-[var(--phr-border-strong)] bg-[var(--phr-bg)] px-3.5 py-2.5 text-sm">
                </div>
                <div>
                    <label for="sort_order" class="block text-sm font-semibold mb-1.5">Display Order</label>
                    <input id="sort_order" type="number" name="sort_order" value="{{ old('sort_order', $country->sort_order ?? 0) }}" min="0"
                           class="w-full rounded-xl border border-[var(--phr-border-strong)] bg-[var(--phr-bg)] px-3.5 py-2.5 text-sm">
                </div>
            </div>

            <div>
                <label for="key_sectors" class="block text-sm font-semibold mb-1.5">Key Sectors (comma-separated)</label>
                <input id="key_sectors" type="text" name="key_sectors" value="{{ old('key_sectors', $country->key_sectors) }}"
                       class="w-full rounded-xl border border-[var(--phr-border-strong)] bg-[var(--phr-bg)] px-3.5 py-2.5 text-sm">
            </div>

            <div>
                <label for="description" class="block text-sm font-semibold mb-1.5">Description</label>
                <textarea id="description" name="description" rows="4"
                          class="w-full rounded-xl border border-[var(--phr-border-strong)] bg-[var(--phr-bg)] px-3.5 py-2.5 text-sm">{{ old('description', $country->description) }}</textarea>
            </div>

            <label class="inline-flex items-center gap-2 text-sm font-semibold">
                <input type="checkbox" name="is_published" value="1" @checked(old('is_published', $country->is_published ?? true)) class="rounded border-slate-300">
                <span>Publish on public website</span>
            </label>

            <div class="flex items-center gap-3 pt-2">
                <button type="submit" class="phr-btn-primary px-6 py-2.5 text-sm">{{ $country->exists ? 'Update Country' : 'Save Country' }}</button>
                <a href="{{ route('admin.countries.index') }}" class="text-sm font-semibold text-[var(--phr-text-muted)] hover:underline">Cancel</a>
            </div>
        </form>
    </div>
</x-layouts.admin>
