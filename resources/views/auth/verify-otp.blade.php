<x-layouts.public title="Email Verification Code | Pashupati HR Solution Pvt. Ltd.">
    <section class="py-20">
        <div class="phr-container max-w-md">
            <div class="phr-card p-8">
                <div class="text-center mb-6">
                    <img src="{{ asset('images/phr-logo-transparent.png') }}" alt="Pashupati HR" class="mx-auto h-12 w-auto mb-3">
                    <h1 class="text-2xl font-extrabold text-[var(--phr-primary)]">Verify Your Login</h1>
                    <p class="mt-2 text-xs text-[var(--phr-text-muted)]">
                        For your security, please enter the 6-digit verification code sent to
                        <strong class="text-[var(--phr-text)]">{{ $maskedEmail }}</strong>.
                    </p>
                </div>

                @if(session('status'))
                    <div class="mb-4 rounded-xl bg-emerald-50 border border-emerald-200 p-3 text-xs font-medium text-emerald-800">
                        {{ session('status') }}
                    </div>
                @endif

                @if(!empty($localPreviewCode))
                    <div class="mb-4 rounded-xl border border-amber-300 bg-amber-50 p-4 text-center text-amber-900">
                        <p class="text-[11px] font-bold uppercase tracking-wider text-amber-700">Local Testing OTP Code (MAIL_MAILER={{ config('mail.default') }})</p>
                        <p class="mt-1 font-mono text-2xl font-extrabold tracking-[0.35em] text-amber-950">{{ $localPreviewCode }}</p>
                        <p class="mt-1 text-[11px] text-amber-800">Shown only in local log/array mail mode. Configure SMTP in .env for real email delivery.</p>
                    </div>
                @endif

                @if($errors->any())
                    <div class="mb-4 rounded-xl bg-red-50 border border-red-200 p-3 text-xs font-medium text-red-700" role="alert">
                        {{ $errors->first() }}
                    </div>
                @endif

                <form method="POST" action="{{ route('login.otp.verify') }}" class="space-y-4">
                    @csrf
                    <div>
                        <label for="code" class="block text-sm font-semibold mb-1.5">6-Digit Verification Code</label>
                        <input id="code" type="text" name="code" inputmode="numeric" pattern="[0-9]{6}" maxlength="6"
                               required autofocus autocomplete="one-time-code" placeholder="000000"
                               class="w-full rounded-xl border border-[var(--phr-border-strong)] bg-[var(--phr-bg)] px-4 py-3 text-center text-xl font-bold tracking-[0.4em]">
                    </div>

                    <button type="submit" class="phr-btn-primary w-full py-3 text-sm">Verify & Enter Portal</button>
                </form>

                <div class="mt-6 flex items-center justify-between border-t border-[var(--phr-border)] pt-4 text-xs">
                    <form method="POST" action="{{ route('login.otp.resend') }}">
                        @csrf
                        <button type="submit" class="font-semibold text-[var(--phr-secondary)] hover:underline">
                            Resend Verification Code
                        </button>
                    </form>
                    <a href="{{ route('login') }}" class="text-[var(--phr-text-muted)] hover:underline">Back to Sign In</a>
                </div>
            </div>
        </div>
    </section>
</x-layouts.public>
