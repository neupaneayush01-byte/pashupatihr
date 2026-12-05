<?php

namespace App\Providers;

use App\Models\SiteSetting;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use Illuminate\Validation\Rules\Password;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void {}

    public function boot(): void
    {
        Password::defaults(function () {
            $rule = Password::min(8);

            return $this->app->isProduction()
                ? $rule->letters()->numbers()->mixedCase()
                : $rule;
        });

        RateLimiter::for('login', function (Request $request) {
            $identifier = strtolower((string) $request->input('login_id', 'guest'));

            return Limit::perMinute(5)->by($identifier.'|'.$request->ip());
        });

        RateLimiter::for('contact', function (Request $request) {
            return Limit::perHour(10)->by($request->ip());
        });

        RateLimiter::for('track', function (Request $request) {
            return Limit::perMinute(20)->by($request->ip());
        });

        View::composer(['components.layouts.public', 'public.*'], function ($view): void {
            if (! $view->offsetExists('siteSettings')) {
                try {
                    $settings = SiteSetting::allMap();
                } catch (\Throwable) {
                    $settings = [];
                }
                $view->with('siteSettings', $settings);
            }
        });
    }
}
