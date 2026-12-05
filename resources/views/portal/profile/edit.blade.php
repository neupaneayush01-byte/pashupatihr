<x-layouts.admin title="My Profile & Security">
    <div class="max-w-3xl mx-auto">
        <div class="phr-card p-6 sm:p-8">
            <div class="mb-6 flex flex-wrap items-center gap-4 border-b border-[var(--phr-border)] pb-6">
                @if($user->photoUrl())
                    <img src="{{ $user->photoUrl() }}" alt="{{ $user->name }}" class="h-20 w-20 rounded-full object-cover border-2 border-[var(--phr-primary)]">
                @else
                    <div class="flex h-20 w-20 items-center justify-center rounded-full bg-[var(--phr-primary)] text-2xl font-bold text-white">
                        {{ strtoupper(substr($user->name, 0, 1)) }}
                    </div>
                @endif
                <div>
                    <h2 class="text-xl font-bold text-[var(--phr-text)]">{{ $user->name }}</h2>
                    <p class="text-sm text-[var(--phr-muted)]">{{ $user->email }} · {{ $user->phone }}</p>
                    <span class="mt-1 inline-block rounded-full bg-emerald-100 px-3 py-0.5 text-xs font-semibold text-emerald-800">
                        {{ $user->isOwner() ? 'Owner (Full Access)' : ucfirst($user->role) }}
                    </span>
                </div>
            </div>

            <form method="POST" action="{{ route('portal.profile.update') }}" enctype="multipart/form-data" class="space-y-6">
                @csrf
                @method('PUT')

                <div class="grid gap-5 sm:grid-cols-2">
                    <div>
                        <label for="name" class="block text-sm font-semibold mb-1.5">Full Name</label>
                        <input id="name" type="text" name="name" value="{{ old('name', $user->name) }}" required
                               class="w-full rounded-xl border border-[var(--phr-border-strong)] bg-[var(--phr-bg)] px-4 py-2.5 text-sm">
                        @error('name') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="email" class="block text-sm font-semibold mb-1.5">Email Address</label>
                        <input id="email" type="email" name="email" value="{{ old('email', $user->email) }}" required
                               class="w-full rounded-xl border border-[var(--phr-border-strong)] bg-[var(--phr-bg)] px-4 py-2.5 text-sm">
                        @error('email') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="phone" class="block text-sm font-semibold mb-1.5">Phone Number</label>
                        <input id="phone" type="text" name="phone" value="{{ old('phone', $user->phone) }}" required
                               class="w-full rounded-xl border border-[var(--phr-border-strong)] bg-[var(--phr-bg)] px-4 py-2.5 text-sm">
                        @error('phone') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="photo" class="block text-sm font-semibold mb-1.5">Profile Photo (JPG, PNG, WebP)</label>
                        <input id="photo" type="file" name="photo" accept=".jpg,.jpeg,.png,.webp"
                               class="w-full rounded-xl border border-[var(--phr-border-strong)] bg-[var(--phr-bg)] px-3 py-2 text-xs">
                        @error('photo') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                    </div>
                </div>

                <div class="border-t border-[var(--phr-border)] pt-6">
                    <h3 class="text-base font-bold mb-1">Change Password (Optional)</h3>
                    <p class="text-xs text-[var(--phr-muted)] mb-4">Leave blank if you want to keep your current password.</p>

                    <div class="grid gap-5 sm:grid-cols-3">
                        <div>
                            <label for="current_password" class="block text-sm font-semibold mb-1.5">Current Password</label>
                            <input id="current_password" type="password" name="current_password"
                                   class="w-full rounded-xl border border-[var(--phr-border-strong)] bg-[var(--phr-bg)] px-4 py-2.5 text-sm">
                            @error('current_password') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label for="new_password" class="block text-sm font-semibold mb-1.5">New Password</label>
                            <input id="new_password" type="password" name="new_password"
                                   class="w-full rounded-xl border border-[var(--phr-border-strong)] bg-[var(--phr-bg)] px-4 py-2.5 text-sm">
                            @error('new_password') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label for="new_password_confirmation" class="block text-sm font-semibold mb-1.5">Confirm New Password</label>
                            <input id="new_password_confirmation" type="password" name="new_password_confirmation"
                                   class="w-full rounded-xl border border-[var(--phr-border-strong)] bg-[var(--phr-bg)] px-4 py-2.5 text-sm">
                        </div>
                    </div>
                </div>

                <div class="flex items-center justify-end gap-3 pt-2">
                    <a href="{{ $user->dashboardRoute() }}" class="rounded-xl border border-[var(--phr-border)] px-5 py-2.5 text-sm font-semibold hover:bg-[var(--phr-bg)] transition">Back to Dashboard</a>
                    <button type="submit" class="phr-btn-primary px-6 py-2.5 text-sm">Save Profile Changes</button>
                </div>
            </form>
        </div>
    </div>
</x-layouts.admin>
