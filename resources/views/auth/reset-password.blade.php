<x-layouts.public title="Set New Password | Pashupati HR Solution">
    <section class="py-20">
        <div class="phr-container max-w-md">
            <div class="phr-card p-8">
                <h1 class="text-2xl font-extrabold text-[var(--phr-primary)] mb-6">Create New Password</h1>

                @if($errors->any())
                    <div class="mb-4 rounded-xl bg-red-50 border border-red-200 p-3 text-xs text-red-700">{{ $errors->first() }}</div>
                @endif

                <form method="POST" action="{{ route('password.update') }}" class="space-y-4">
                    @csrf
                    <input type="hidden" name="token" value="{{ $token }}">

                    <div>
                        <label for="email" class="block text-sm font-semibold mb-1.5">Email</label>
                        <input id="email" type="email" name="email" value="{{ old('email', $email) }}" required
                               class="w-full rounded-xl border border-[var(--phr-border-strong)] bg-[var(--phr-bg)] px-4 py-3 text-sm">
                    </div>
                    <div>
                        <label for="password" class="block text-sm font-semibold mb-1.5">New Password</label>
                        <input id="password" type="password" name="password" required
                               class="w-full rounded-xl border border-[var(--phr-border-strong)] bg-[var(--phr-bg)] px-4 py-3 text-sm">
                    </div>
                    <div>
                        <label for="password_confirmation" class="block text-sm font-semibold mb-1.5">Confirm Password</label>
                        <input id="password_confirmation" type="password" name="password_confirmation" required
                               class="w-full rounded-xl border border-[var(--phr-border-strong)] bg-[var(--phr-bg)] px-4 py-3 text-sm">
                    </div>

                    <button type="submit" class="phr-btn-primary w-full py-3 text-sm">Update Password</button>
                </form>
            </div>
        </div>
    </section>
</x-layouts.public>
