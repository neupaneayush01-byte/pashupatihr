<x-layouts.public title="Forgot Password | Pashupati HR Solution">
    <section class="py-20">
        <div class="phr-container max-w-md">
            <div class="phr-card p-8">
                <h1 class="text-2xl font-extrabold text-[var(--phr-primary)] mb-2">Reset Password</h1>
                <p class="text-xs text-[var(--phr-text-muted)] mb-6">Enter your registered email address to receive a password reset link.</p>

                @if(session('status'))
                    <div class="mb-4 rounded-xl bg-emerald-50 border border-emerald-200 p-3 text-xs text-emerald-800">{{ session('status') }}</div>
                @endif
                @error('email')
                    <div class="mb-4 rounded-xl bg-red-50 border border-red-200 p-3 text-xs text-red-700">{{ $message }}</div>
                @enderror

                <form method="POST" action="{{ route('password.email') }}" class="space-y-4">
                    @csrf
                    <div>
                        <label for="email" class="block text-sm font-semibold mb-1.5">Email Address</label>
                        <input id="email" type="email" name="email" value="{{ old('email') }}" required
                               class="w-full rounded-xl border border-[var(--phr-border-strong)] bg-[var(--phr-bg)] px-4 py-3 text-sm">
                    </div>
                    <button type="submit" class="phr-btn-primary w-full py-3 text-sm">Send Reset Link</button>
                </form>
            </div>
        </div>
    </section>
</x-layouts.public>
