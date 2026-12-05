<x-layouts.public title="Portal Sign In | Pashupati HR Solution Pvt. Ltd.">
    <section class="py-20">
        <div class="phr-container max-w-md">
            <div class="phr-card p-8">
                <div class="text-center mb-6">
                    <img src="{{ asset('images/phr-logo-transparent.png') }}" alt="Pashupati HR" class="mx-auto h-12 w-auto mb-3">
                    <h1 class="text-2xl font-extrabold text-[var(--phr-primary)]">Staff & Agent Portal</h1>
                    <p class="mt-1 text-xs text-[var(--phr-text-muted)]">Sign in securely with your email or phone number</p>
                </div>

                @if(session('status'))
                    <div class="mb-4 rounded-xl bg-emerald-50 border border-emerald-200 p-3 text-xs font-medium text-emerald-800">
                        {{ session('status') }}
                    </div>
                @endif

                @if($errors->any())
                    <div class="mb-4 rounded-xl bg-red-50 border border-red-200 p-3 text-xs font-medium text-red-700" role="alert">
                        {{ $errors->first() }}
                    </div>
                @endif

                <form method="POST" action="{{ route('login.submit') }}" class="space-y-4">
                    @csrf
                    <div>
                        <label for="login_id" class="block text-sm font-semibold mb-1.5">Email or Phone Number</label>
                        <input id="login_id" type="text" name="login_id" value="{{ old('login_id') }}" required autofocus
                               placeholder="e.g. ayush@pashupatihr.com or 98..."
                               class="w-full rounded-xl border border-[var(--phr-border-strong)] bg-[var(--phr-bg)] px-4 py-3 text-sm">
                    </div>

                    <div>
                        <div class="flex items-center justify-between mb-1.5">
                            <label for="password" class="block text-sm font-semibold">Password / Agent PIN</label>
                            <a href="{{ route('password.request') }}" class="text-xs font-semibold text-[var(--phr-secondary)] hover:underline">Forgot password?</a>
                        </div>
                        <input id="password" type="password" name="password" required placeholder="Password or 4-8 digit Agent PIN"
                               class="w-full rounded-xl border border-[var(--phr-border-strong)] bg-[var(--phr-bg)] px-4 py-3 text-sm">
                    </div>

                    <label class="flex items-center gap-2 text-xs text-[var(--phr-text-muted)]">
                        <input type="checkbox" name="remember" value="1" class="rounded border-slate-300">
                        <span>Keep me signed in on this device</span>
                    </label>

                    <button type="submit" class="phr-btn-primary w-full py-3 text-sm">Sign In</button>
                </form>
            </div>
        </div>
    </section>
</x-layouts.public>
