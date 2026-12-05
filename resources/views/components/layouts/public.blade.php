@props([
    'title' => null,
    'description' => null,
    'canonical' => null,
    'ogImage' => null,
    'schemas' => [],
])
@php
    $companyName = $siteSettings['company_name'] ?? 'Pashupati HR Solution Pvt. Ltd.';
    $metaTitle = $title ?: ($siteSettings['seo_default_title'] ?? $companyName);
    $metaDescription = $description ?: ($siteSettings['seo_default_description'] ?? 'Government-authorized overseas manpower recruitment agency in Nepal.');
    $canonicalUrl = $canonical ?: url()->current();
    $socialImage = $ogImage ?: asset('images/PHR_logo.jpg');
    $primaryHex = $siteSettings['brand_primary_color'] ?? '#0B5F16';
    $secondaryHex = $siteSettings['brand_secondary_color'] ?? '#0D47A1';
    $accentHex = $siteSettings['brand_accent_color'] ?? '#FF7A2F';
@endphp
<!DOCTYPE html>
<html lang="en" data-theme="light">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $metaTitle }}</title>
    <meta name="description" content="{{ $metaDescription }}">
    <link rel="canonical" href="{{ $canonicalUrl }}">

    <!-- Open Graph -->
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="{{ $companyName }}">
    <meta property="og:title" content="{{ $metaTitle }}">
    <meta property="og:description" content="{{ $metaDescription }}">
    <meta property="og:url" content="{{ $canonicalUrl }}">
    <meta property="og:image" content="{{ $socialImage }}">

    <!-- Twitter / X -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{{ $metaTitle }}">
    <meta name="twitter:description" content="{{ $metaDescription }}">
    <meta name="twitter:image" content="{{ $socialImage }}">

    <link rel="icon" type="image/png" href="{{ asset('images/phr-logo-transparent.png') }}">

    <style>
        :root {
            --phr-primary: {{ $primaryHex }};
            --phr-secondary: {{ $secondaryHex }};
            --phr-accent: {{ $accentHex }};
        }
        /* Hide raw Google Translate overlay frames cleanly; use custom dropdown */
        .goog-te-banner-frame.skiptranslate,
        .VIpgJd-ZVi9od-ORHb-OEVmcd,
        .VIpgJd-ZVi9od-xl07Ob-OEVmcd,
        #goog-gt-tt { display: none !important; }
        body { top: 0 !important; }
    </style>

    <script>
        (function () {
            const saved = localStorage.getItem('phr_theme') || 'light';
            document.documentElement.setAttribute('data-theme', saved);
        })();
    </script>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    @foreach($schemas as $schema)
        <script type="application/ld+json">{!! json_encode($schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
    @endforeach
</head>
<body class="min-h-screen flex flex-col overflow-x-clip antialiased selection:bg-[var(--phr-primary)] selection:text-white"
      x-data="{ trackModalOpen: false }"
      @keydown.escape.window="trackModalOpen = false">

    <a href="#main-content" class="sr-only focus:not-sr-only focus:fixed focus:top-2 focus:left-2 focus:z-50 focus:rounded-lg focus:bg-[var(--phr-primary)] focus:px-4 focus:py-2 focus:text-white">
        Skip to main content
    </a>

    <x-public.header :siteSettings="$siteSettings" />

    <main id="main-content" class="flex-1 overflow-x-clip">
        {{ $slot }}
    </main>

    <x-public.footer :siteSettings="$siteSettings" />

    <x-public.floating-widgets :siteSettings="$siteSettings" />

    <!-- Track CV Modal (Preserved Dual Applicant / Agent Flow) -->
    <div x-show="trackModalOpen" x-transition.opacity x-cloak
         class="fixed inset-0 z-50 flex items-center justify-center bg-slate-950/70 p-4 backdrop-blur-sm"
         role="dialog" aria-modal="true" aria-labelledby="track-modal-title">
        <div @click.away="trackModalOpen = false"
             class="relative w-full max-w-md rounded-2xl border border-slate-800 bg-slate-900 p-7 text-slate-100 shadow-2xl">
            <button type="button" @click="trackModalOpen = false"
                    class="absolute top-4 right-4 rounded-lg p-1.5 text-slate-400 hover:bg-slate-800 hover:text-white"
                    aria-label="Close Track CV modal">
                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>

            <div class="flex items-center gap-3 mb-5">
                <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-[var(--phr-primary)]/20 text-[var(--phr-emerald)]">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                </div>
                <div>
                    <h2 id="track-modal-title" class="text-lg font-bold text-white">Track CV & Portal Access</h2>
                    <p class="text-xs text-slate-400">Select your access type to continue</p>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <a href="{{ route('track') }}"
                   class="group flex flex-col items-center justify-center rounded-xl border border-slate-800 bg-slate-800/50 p-6 text-center transition hover:-translate-y-1 hover:border-sky-400/50 hover:bg-slate-800">
                    <span class="mb-3 flex h-12 w-12 items-center justify-center rounded-full bg-sky-500/15 text-sky-400 group-hover:bg-sky-500/25">
                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                    </span>
                    <span class="font-semibold text-white">Applicant</span>
                    <span class="mt-1 text-xs text-slate-400">Track via Passport No.</span>
                </a>

                <a href="{{ route('login') }}"
                   class="group flex flex-col items-center justify-center rounded-xl border border-slate-800 bg-slate-800/50 p-6 text-center transition hover:-translate-y-1 hover:border-emerald-400/50 hover:bg-slate-800">
                    <span class="mb-3 flex h-12 w-12 items-center justify-center rounded-full bg-emerald-500/15 text-emerald-400 group-hover:bg-emerald-500/25">
                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                    </span>
                    <span class="font-semibold text-white">Staff / Agent</span>
                    <span class="mt-1 text-xs text-slate-400">Portal Sign In</span>
                </a>
            </div>
        </div>
    </div>
</body>
</html>
