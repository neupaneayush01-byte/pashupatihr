<x-layouts.admin :title="$sector->exists ? 'Edit Sector' : 'Add Industry Sector'">
    <div class="phr-card p-6 sm:p-8 max-w-2xl">
        <form method="POST"
              action="{{ $sector->exists ? route('admin.sectors.update', $sector) : route('admin.sectors.store') }}"
              class="space-y-4">
            @csrf
            @if($sector->exists) @method('PUT') @endif

            <div>
                <label for="name" class="block text-sm font-semibold mb-1.5">Sector Title *</label>
                <input id="name" type="text" name="name" value="{{ old('name', $sector->name) }}" required
                       class="w-full rounded-xl border border-[var(--phr-border-strong)] bg-[var(--phr-bg)] px-3.5 py-2.5 text-sm">
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="slug" class="block text-sm font-semibold mb-1.5">URL Slug (optional)</label>
                    <input id="slug" type="text" name="slug" value="{{ old('slug', $sector->slug) }}"
                           class="w-full rounded-xl border border-[var(--phr-border-strong)] bg-[var(--phr-bg)] px-3.5 py-2.5 text-sm">
                </div>
                <div>
                    <label for="sort_order" class="block text-sm font-semibold mb-1.5">Display Order</label>
                    <input id="sort_order" type="number" name="sort_order" value="{{ old('sort_order', $sector->sort_order ?? 0) }}" min="0"
                           class="w-full rounded-xl border border-[var(--phr-border-strong)] bg-[var(--phr-bg)] px-3.5 py-2.5 text-sm">
                </div>
            </div>

            <div>
                <label for="icon" class="block text-sm font-semibold mb-1.5">Sector Icon</label>
                <select id="icon" name="icon" class="w-full rounded-xl border border-[var(--phr-border-strong)] bg-[var(--phr-bg)] px-3.5 py-2.5 text-sm">
                    @foreach(['hard-hat' => 'Construction (Hard Hat)', 'building-hotel' => 'Hospitality (Hotel)', 'factory' => 'Manufacturing (Factory)', 'flame' => 'Oil & Gas (Flame)', 'truck' => 'Logistics (Truck)', 'shield' => 'Facility / Security (Shield)', 'heart-pulse' => 'Healthcare (Pulse)', 'sprout' => 'Agriculture (Sprout)', 'briefcase' => 'General Manpower (Briefcase)'] as $iconVal => $iconText)
                        <option value="{{ $iconVal }}" @selected(old('icon', $sector->icon ?? 'briefcase') === $iconVal)>{{ $iconText }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label for="roles_list" class="block text-sm font-semibold mb-1.5">Job Roles (comma-separated)</label>
                <textarea id="roles_list" name="roles_list" rows="3"
                          class="w-full rounded-xl border border-[var(--phr-border-strong)] bg-[var(--phr-bg)] px-3.5 py-2.5 text-sm">{{ old('roles_list', $sector->roles_list) }}</textarea>
            </div>

            <div>
                <label for="description" class="block text-sm font-semibold mb-1.5">Description</label>
                <textarea id="description" name="description" rows="4"
                          class="w-full rounded-xl border border-[var(--phr-border-strong)] bg-[var(--phr-bg)] px-3.5 py-2.5 text-sm">{{ old('description', $sector->description) }}</textarea>
            </div>

            <label class="inline-flex items-center gap-2 text-sm font-semibold">
                <input type="checkbox" name="is_published" value="1" @checked(old('is_published', $sector->is_published ?? true)) class="rounded border-slate-300">
                <span>Publish on public website</span>
            </label>

            <div class="flex items-center gap-3 pt-2">
                <button type="submit" class="phr-btn-primary px-6 py-2.5 text-sm">{{ $sector->exists ? 'Update Sector' : 'Save Sector' }}</button>
                <a href="{{ route('admin.sectors.index') }}" class="text-sm font-semibold text-[var(--phr-text-muted)] hover:underline">Cancel</a>
            </div>
        </form>
    </div>
</x-layouts.admin>
