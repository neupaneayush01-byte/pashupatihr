<x-layouts.admin :title="$user->exists ? 'Edit User' : 'Create User'">
    <div class="phr-card p-6 sm:p-8 max-w-2xl" x-data="{ role: '{{ old('role', $user->role ?: 'staff') }}' }">
        <form method="POST"
              action="{{ $user->exists ? route('admin.users.update', $user) : route('admin.users.store') }}"
              enctype="multipart/form-data"
              class="space-y-5">
            @csrf
            @if($user->exists) @method('PUT') @endif

            <div>
                <label for="name" class="block text-sm font-semibold mb-1.5">Full Name *</label>
                <input id="name" type="text" name="name" value="{{ old('name', $user->name) }}" required
                       class="w-full rounded-xl border border-[var(--phr-border-strong)] bg-[var(--phr-bg)] px-3.5 py-2.5 text-sm">
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="email" class="block text-sm font-semibold mb-1.5">Email *</label>
                    <input id="email" type="email" name="email" value="{{ old('email', $user->email) }}" required
                           class="w-full rounded-xl border border-[var(--phr-border-strong)] bg-[var(--phr-bg)] px-3.5 py-2.5 text-sm">
                </div>
                <div>
                    <label for="phone" class="block text-sm font-semibold mb-1.5">Phone *</label>
                    <input id="phone" type="text" name="phone" value="{{ old('phone', $user->phone) }}" required
                           class="w-full rounded-xl border border-[var(--phr-border-strong)] bg-[var(--phr-bg)] px-3.5 py-2.5 text-sm">
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div>
                    <label for="role" class="block text-sm font-semibold mb-1.5">Account Type *</label>
                    <select id="role" name="role" x-model="role" required class="w-full rounded-xl border border-[var(--phr-border-strong)] bg-[var(--phr-bg)] px-3.5 py-2.5 text-sm">
                        @foreach($allowedRoles as $r)
                            <option value="{{ $r }}" @selected(old('role', $user->role) === $r)>{{ ucfirst($r) }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="position_title" class="block text-sm font-semibold mb-1.5">Position / Designation</label>
                    <input id="position_title" type="text" name="position_title" list="position-presets"
                           value="{{ old('position_title', $user->position_title) }}"
                           placeholder="e.g. Receptionist, Kitchen Staff, Document Manager"
                           class="w-full rounded-xl border border-[var(--phr-border-strong)] bg-[var(--phr-bg)] px-3.5 py-2.5 text-sm">
                    <datalist id="position-presets">
                        @foreach(\App\Models\User::STAFF_POSITION_PRESETS as $preset)
                            <option value="{{ $preset }}">
                        @endforeach
                    </datalist>
                </div>

                <div>
                    <label for="status" class="block text-sm font-semibold mb-1.5">Status *</label>
                    <select id="status" name="status" required class="w-full rounded-xl border border-[var(--phr-border-strong)] bg-[var(--phr-bg)] px-3.5 py-2.5 text-sm">
                        @foreach(\App\Models\User::STATUSES as $st)
                            <option value="{{ $st }}" @selected(old('status', $user->status) === $st)>{{ ucfirst($st) }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <!-- Staff & Admin Salary + Password -->
            <div x-show="role !== 'agent'" x-cloak class="space-y-4">
                <div>
                    <label for="salary" class="block text-sm font-semibold mb-1.5">Monthly Salary (NPR)</label>
                    <input id="salary" type="number" step="0.01" name="salary" value="{{ old('salary', $user->salary ?? 0) }}"
                           class="w-full rounded-xl border border-[var(--phr-border-strong)] bg-[var(--phr-bg)] px-3.5 py-2.5 text-sm">
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="password" class="block text-sm font-semibold mb-1.5">
                            {{ $user->exists ? 'New Password (optional)' : 'Temporary Password *' }}
                        </label>
                        <input id="password" type="password" name="password"
                               :required="role !== 'agent' && {{ $user->exists ? 'false' : 'true' }}"
                               class="w-full rounded-xl border border-[var(--phr-border-strong)] bg-[var(--phr-bg)] px-3.5 py-2.5 text-sm">
                    </div>
                    <div>
                        <label for="password_confirmation" class="block text-sm font-semibold mb-1.5">Confirm Password</label>
                        <input id="password_confirmation" type="password" name="password_confirmation"
                               :required="role !== 'agent' && {{ $user->exists ? 'false' : 'true' }}"
                               class="w-full rounded-xl border border-[var(--phr-border-strong)] bg-[var(--phr-bg)] px-3.5 py-2.5 text-sm">
                    </div>
                </div>
                <p class="text-xs text-[var(--phr-muted)]">Staff & Admin users must change their temporary password on first login.</p>
            </div>

            <!-- Agent PIN (No complex password needed) -->
            <div x-show="role === 'agent'" x-cloak class="rounded-2xl border border-emerald-500/30 bg-emerald-500/10 p-4 space-y-2">
                <label for="agent_pin" class="block text-sm font-bold text-emerald-700 dark:text-emerald-300">
                    Agent Login PIN (4–8 digits)
                </label>
                <input id="agent_pin" type="text" name="agent_pin" inputmode="numeric" maxlength="8"
                       value="{{ old('agent_pin') }}"
                       placeholder="{{ $user->exists ? 'Leave blank to keep existing PIN, or enter new 4-8 digits' : 'Leave blank to auto-generate a 6-digit PIN' }}"
                       class="w-full rounded-xl border border-emerald-500/40 bg-[var(--phr-bg)] px-3.5 py-2.5 text-sm font-mono tracking-widest">
                <p class="text-xs text-[var(--phr-muted)]">
                    Agents sign in using their Email/Phone + PIN without needing a password. If left blank on creation, a 6-digit PIN is automatically generated and shown on screen.
                </p>
            </div>

            <div>
                <label for="photo" class="block text-sm font-semibold mb-1.5">Profile Photo</label>
                <input id="photo" type="file" name="photo" accept=".jpg,.jpeg,.png,.webp"
                       class="w-full rounded-xl border border-[var(--phr-border-strong)] bg-[var(--phr-bg)] px-3.5 py-2 text-sm">
            </div>

            <div class="flex items-center gap-3 pt-3">
                <button type="submit" class="phr-btn-primary px-7 py-2.5 text-sm">{{ $user->exists ? 'Update User' : 'Create User' }}</button>
                <a href="{{ route('admin.users.index') }}" class="text-sm font-semibold text-[var(--phr-text-muted)] hover:underline">Cancel</a>
            </div>
        </form>
    </div>
</x-layouts.admin>
