<x-layouts.admin :title="$member->exists ? 'Edit Team Profile' : 'Add Team Profile'">
    <div class="phr-card p-6 sm:p-8 max-w-3xl">
        <form method="POST"
              action="{{ $member->exists ? route('admin.leadership.update', $member) : route('admin.leadership.store') }}"
              enctype="multipart/form-data"
              class="space-y-4">
            @csrf
            @if($member->exists) @method('PUT') @endif

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label for="name" class="block text-sm font-semibold mb-1.5">Full Name *</label>
                    <input id="name" type="text" name="name" value="{{ old('name', $member->name) }}" required
                           class="w-full rounded-xl border border-[var(--phr-border-strong)] bg-[var(--phr-bg)] px-3.5 py-2.5 text-sm">
                </div>
                <div>
                    <label for="designation" class="block text-sm font-semibold mb-1.5">Designation *</label>
                    <input id="designation" type="text" name="designation" value="{{ old('designation', $member->designation) }}" required
                           class="w-full rounded-xl border border-[var(--phr-border-strong)] bg-[var(--phr-bg)] px-3.5 py-2.5 text-sm">
                </div>
                <div>
                    <label for="location" class="block text-sm font-semibold mb-1.5">Location</label>
                    <input id="location" type="text" name="location" value="{{ old('location', $member->location) }}"
                           class="w-full rounded-xl border border-[var(--phr-border-strong)] bg-[var(--phr-bg)] px-3.5 py-2.5 text-sm">
                </div>
                <div>
                    <label for="role_group" class="block text-sm font-semibold mb-1.5">Group *</label>
                    <select id="role_group" name="role_group" required class="w-full rounded-xl border border-[var(--phr-border-strong)] bg-[var(--phr-bg)] px-3.5 py-2.5 text-sm">
                        <option value="board" @selected(old('role_group', $member->role_group) === 'board')>Board of Directors</option>
                        <option value="management" @selected(old('role_group', $member->role_group) === 'management')>Departmental Management</option>
                    </select>
                </div>
            </div>

            <div>
                <label for="bio" class="block text-sm font-semibold mb-1.5">Short Biography</label>
                <textarea id="bio" name="bio" rows="2"
                          class="w-full rounded-xl border border-[var(--phr-border-strong)] bg-[var(--phr-bg)] px-3.5 py-2.5 text-sm">{{ old('bio', $member->bio) }}</textarea>
            </div>
            <div>
                <label for="message" class="block text-sm font-semibold mb-1.5">Executive Message (optional)</label>
                <textarea id="message" name="message" rows="5"
                          class="w-full rounded-xl border border-[var(--phr-border-strong)] bg-[var(--phr-bg)] px-3.5 py-2.5 text-sm">{{ old('message', $member->message) }}</textarea>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label for="photo" class="block text-sm font-semibold mb-1.5">Profile Photo (max 15MB)</label>
                    @if($member->exists && $member->photoUrl())
                        <div class="mb-2 flex items-center gap-3 rounded-xl border border-[var(--phr-border)] bg-[var(--phr-bg)] p-2">
                            <img src="{{ $member->photoUrl() }}" alt="{{ $member->name }}" class="h-14 w-14 rounded-full object-cover border border-emerald-500/40">
                            <span class="text-xs text-[var(--phr-text-muted)]">Saved profile photo</span>
                        </div>
                    @endif
                    <input id="photo" type="file" name="photo" accept=".jpg,.jpeg,.png,.webp"
                           class="w-full rounded-xl border border-[var(--phr-border-strong)] bg-[var(--phr-bg)] px-3.5 py-2 text-sm">
                </div>
                <div>
                    <label for="sort_order" class="block text-sm font-semibold mb-1.5">Sort Order</label>
                    <input id="sort_order" type="number" name="sort_order" value="{{ old('sort_order', $member->sort_order ?? 0) }}"
                           class="w-full rounded-xl border border-[var(--phr-border-strong)] bg-[var(--phr-bg)] px-3.5 py-2.5 text-sm">
                </div>
            </div>

            <label class="flex items-center gap-2 text-sm font-semibold">
                <input type="checkbox" name="is_published" value="1" @checked(old('is_published', $member->is_published))>
                <span>Published</span>
            </label>

            <div class="flex items-center gap-3 pt-2">
                <button type="submit" class="phr-btn-primary px-7 py-2.5 text-sm">{{ $member->exists ? 'Update Profile' : 'Save Profile' }}</button>
                <a href="{{ route('admin.leadership.index') }}" class="text-sm font-semibold text-[var(--phr-text-muted)] hover:underline">Cancel</a>
            </div>
        </form>
    </div>
</x-layouts.admin>
