<x-layouts.admin title="Required First-Login Password Change">
    <div class="max-w-lg mx-auto">
        <div class="phr-card p-6 sm:p-8">
            <div class="mb-6 rounded-xl border border-amber-300 bg-amber-50 p-4 text-xs text-amber-900">
                <strong class="block text-sm font-bold mb-1">Security Action Required</strong>
                Because your account was newly created or had its password reset by an administrator, you must set a new personal password before accessing any portal tools.
            </div>

            <form method="POST" action="{{ route('portal.password.force.update') }}" class="space-y-4">
                @csrf
                <div>
                    <label for="password" class="block text-sm font-semibold mb-1.5">New Strong Password</label>
                    <input id="password" type="password" name="password" required autofocus
                           class="w-full rounded-xl border border-[var(--phr-border-strong)] bg-[var(--phr-bg)] px-4 py-2.5 text-sm">
                    @error('password') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="password_confirmation" class="block text-sm font-semibold mb-1.5">Confirm New Password</label>
                    <input id="password_confirmation" type="password" name="password_confirmation" required
                           class="w-full rounded-xl border border-[var(--phr-border-strong)] bg-[var(--phr-bg)] px-4 py-2.5 text-sm">
                </div>

                <button type="submit" class="phr-btn-primary w-full py-3 text-sm">
                    Update Password & Continue
                </button>
            </form>
        </div>
    </div>
</x-layouts.admin>
