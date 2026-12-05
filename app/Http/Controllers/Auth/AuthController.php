<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Mail\LoginVerificationCodeMail;
use App\Models\User;
use App\Services\ActivityLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\View\View;

class AuthController extends Controller
{
    private const TRUSTED_COOKIE = 'phr_trusted_device';

    private const INACTIVITY_DAYS = 30;

    public function showLoginForm(): View|RedirectResponse
    {
        if (Auth::check()) {
            return redirect(Auth::user()->dashboardRoute());
        }

        return view('auth.login');
    }

    public function login(LoginRequest $request, ActivityLogger $logger): RedirectResponse
    {
        $loginId = trim($request->validated('login_id'));
        $password = $request->validated('password');
        $remember = (bool) $request->boolean('remember');
        $throttleKey = Str::lower($loginId).'|'.$request->ip();

        if (RateLimiter::tooManyAttempts($throttleKey, 5)) {
            $seconds = RateLimiter::availableIn($throttleKey);

            return back()
                ->withInput($request->only('login_id'))
                ->withErrors(['login_id' => "Too many login attempts. Please try again in {$seconds} seconds."]);
        }

        $user = User::query()
            ->where(function ($query) use ($loginId): void {
                $query->where('email', $loginId)->orWhere('phone', $loginId);
            })
            ->first();

        if (! $user) {
            RateLimiter::hit($throttleKey, 60);

            return back()
                ->withInput($request->only('login_id'))
                ->withErrors(['login_id' => 'Invalid credentials. Please check your email/phone and password or PIN.']);
        }

        $isAgentPinLogin = $user->isAgent() && $user->agent_pin && Hash::check($password, $user->agent_pin);
        $isPasswordValid = Hash::check($password, $user->password);

        if (! $isPasswordValid && ! $isAgentPinLogin) {
            RateLimiter::hit($throttleKey, 60);

            return back()
                ->withInput($request->only('login_id'))
                ->withErrors(['login_id' => 'Invalid credentials. Please check your email/phone and password or PIN.']);
        }

        if (! $user->isActive()) {
            return back()
                ->withInput($request->only('login_id'))
                ->withErrors(['login_id' => 'Your account is inactive. Please contact the owner administrator.']);
        }

        RateLimiter::clear($throttleKey);

        // Agents using their PIN authenticate straight to their portal dashboard without email OTP delays
        if ($isAgentPinLogin) {
            return $this->completeLogin($request, $user, $remember, $logger);
        }

        if ($this->requiresEmailOtp($request, $user)) {
            $dispatch = $this->dispatchOtp($user);
            if ($dispatch['code'] === null) {
                return back()
                    ->withInput($request->only('login_id'))
                    ->withErrors(['login_id' => 'Could not deliver verification email via SMTP. Check mail settings in .env.']);
            }
            $request->session()->put('otp_pending_user_id', $user->id);
            $request->session()->put('otp_remember', $remember);

            if ($this->shouldDisplayLocalOtpPreview() || $dispatch['fallback']) {
                $request->session()->put('otp_local_preview_code', $dispatch['code']);
            } else {
                $request->session()->forget('otp_local_preview_code');
            }

            $statusMsg = $dispatch['fallback']
                ? 'SMTP could not reach the mail server locally — use the fallback verification code shown below.'
                : 'A 6-digit verification code has been sent to your registered email address.';

            return redirect()->route('login.otp')->with('status', $statusMsg);
        }

        return $this->completeLogin($request, $user, $remember, $logger);
    }

    public function showOtpForm(Request $request): View|RedirectResponse
    {
        if (! $request->session()->has('otp_pending_user_id')) {
            return redirect()->route('login');
        }

        $user = User::query()->find($request->session()->get('otp_pending_user_id'));
        if (! $user) {
            $request->session()->forget(['otp_pending_user_id', 'otp_remember', 'otp_local_preview_code']);

            return redirect()->route('login');
        }

        return view('auth.verify-otp', [
            'maskedEmail' => $this->maskEmail($user->email),
            'localPreviewCode' => app()->environment('local')
                ? $request->session()->get('otp_local_preview_code')
                : null,
        ]);
    }

    public function verifyOtp(Request $request, ActivityLogger $logger): RedirectResponse
    {
        $request->validate([
            'code' => ['required', 'digits:6'],
        ]);

        $userId = $request->session()->get('otp_pending_user_id');
        if (! $userId) {
            return redirect()->route('login');
        }

        $user = User::query()->find($userId);
        if (! $user || ! $user->isActive()) {
            $request->session()->forget(['otp_pending_user_id', 'otp_remember']);

            return redirect()->route('login')->withErrors(['login_id' => 'Authentication session expired.']);
        }

        $throttleKey = 'otp|'.$user->id.'|'.$request->ip();
        if (RateLimiter::tooManyAttempts($throttleKey, 5)) {
            return back()->withErrors(['code' => 'Too many incorrect codes. Please request a new code.']);
        }

        if (! $user->email_otp_code || ! $user->email_otp_expires_at || $user->email_otp_expires_at->isPast() || ! Hash::check($request->string('code')->toString(), $user->email_otp_code)) {
            RateLimiter::hit($throttleKey, 120);

            return back()->withErrors(['code' => 'Invalid or expired verification code.']);
        }

        RateLimiter::clear($throttleKey);
        $remember = (bool) $request->session()->pull('otp_remember', false);
        $request->session()->forget(['otp_pending_user_id', 'otp_local_preview_code']);

        $user->forceFill([
            'email_otp_code' => null,
            'email_otp_expires_at' => null,
            'last_verified_at' => now(),
        ])->save();

        return $this->completeLogin($request, $user, $remember, $logger);
    }

    public function resendOtp(Request $request): RedirectResponse
    {
        $userId = $request->session()->get('otp_pending_user_id');
        $user = $userId ? User::query()->find($userId) : null;
        if (! $user) {
            return redirect()->route('login');
        }

        $throttleKey = 'otp-resend|'.$user->id.'|'.$request->ip();
        if (RateLimiter::tooManyAttempts($throttleKey, 3)) {
            return back()->withErrors(['code' => 'Please wait a minute before requesting another code.']);
        }
        RateLimiter::hit($throttleKey, 60);

        $dispatch = $this->dispatchOtp($user);
        if ($dispatch['code'] === null) {
            return back()->withErrors(['code' => 'Failed to send verification code via SMTP. Please check mail settings.']);
        }
        if ($this->shouldDisplayLocalOtpPreview() || $dispatch['fallback']) {
            $request->session()->put('otp_local_preview_code', $dispatch['code']);
        } else {
            $request->session()->forget('otp_local_preview_code');
        }

        return back()->with('status', 'A fresh 6-digit verification code has been sent to your registered email.');
    }

    public function logout(Request $request, ActivityLogger $logger): RedirectResponse
    {
        $user = $request->user();
        if ($user) {
            $logger->log('auth.logout', "{$user->name} signed out.", $user, [], $request);
        }

        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->with('status', 'You have been signed out securely.');
    }

    private function requiresEmailOtp(Request $request, User $user): bool
    {
        if (! $user->last_verified_at) {
            return true;
        }

        if ($user->last_verified_at->lt(now()->subDays(self::INACTIVITY_DAYS))) {
            return true;
        }

        if ($user->last_login && $user->last_login->lt(now()->subDays(self::INACTIVITY_DAYS))) {
            return true;
        }

        return ! $this->hasValidTrustedDeviceCookie($request, $user);
    }

    private function hasValidTrustedDeviceCookie(Request $request, User $user): bool
    {
        $cookieValue = (string) $request->cookie(self::TRUSTED_COOKIE, '');
        if ($cookieValue === '') {
            return false;
        }

        $expected = hash_hmac('sha256', $user->id.'|'.$user->email, (string) config('app.key'));

        return hash_equals($expected, $cookieValue);
    }

    /**
     * @return array{code: ?string, fallback: bool}
     */
    private function dispatchOtp(User $user): array
    {
        $code = (string) random_int(100000, 999999);

        $user->forceFill([
            'email_otp_code' => Hash::make($code),
            'email_otp_expires_at' => now()->addMinutes(10),
        ])->save();

        try {
            Mail::to($user->email)->send(new LoginVerificationCodeMail($code, $user));

            return ['code' => $code, 'fallback' => false];
        } catch (\Throwable $e) {
            report($e);

            if (app()->environment('local')) {
                try {
                    Mail::mailer('log')->to($user->email)->send(new LoginVerificationCodeMail($code, $user));
                } catch (\Throwable) {
                }

                return ['code' => $code, 'fallback' => true];
            }

            return ['code' => null, 'fallback' => false];
        }
    }

    private function shouldDisplayLocalOtpPreview(): bool
    {
        return app()->environment('local')
            && in_array(config('mail.default'), ['log', 'array'], true);
    }

    private function completeLogin(Request $request, User $user, bool $remember, ActivityLogger $logger): RedirectResponse
    {
        Auth::login($user, $remember);
        $request->session()->regenerate();

        $user->forceFill(['last_login' => now()])->save();

        if ($remember) {
            $token = hash_hmac('sha256', $user->id.'|'.$user->email, (string) config('app.key'));
            Cookie::queue(cookie(
                self::TRUSTED_COOKIE,
                $token,
                60 * 24 * self::INACTIVITY_DAYS,
                '/',
                null,
                $request->isSecure(),
                true,
                false,
                'lax'
            ));
        }

        $logger->log('auth.login', "{$user->name} ({$user->role}) signed in.", $user, [], $request);

        if ($user->must_change_password) {
            return redirect()->route('portal.password.force')
                ->with('status', 'Welcome! Please set a new password for your account before accessing the portal.');
        }

        return redirect()->intended($user->dashboardRoute());
    }

    private function maskEmail(string $email): string
    {
        [$local, $domain] = array_pad(explode('@', $email, 2), 2, '');
        $visible = substr($local, 0, min(2, strlen($local)));

        return $visible.str_repeat('*', max(2, strlen($local) - 2)).'@'.$domain;
    }
}
