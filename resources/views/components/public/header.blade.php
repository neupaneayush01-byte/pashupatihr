@props(['siteSettings' => []])
@php
    $logoUrl = !empty($siteSettings['company_logo']) ? asset(ltrim($siteSettings['company_logo'], '/')) : asset('images/phr-logo-transparent.png');
    $email = $siteSettings['email'] ?? 'pashupatihr17@gmail.com';
    $phonePrimary = $siteSettings['phone_primary'] ?? '+977-01-5923100';
    $licenseNo = $siteSettings['license_number'] ?? '1400/074/075';
@endphp

<!-- Top Utility Bar -->
<div class="bg-[#091D0D] text-slate-200 text-xs border-b border-white/10">
    <div class="phr-container flex flex-wrap items-center justify-between gap-2 py-2">
        <div class="flex flex-wrap items-center gap-x-4 gap-y-1">
            <a href="{{ route('home') }}#office-map" class="inline-flex items-center gap-1.5 text-sky-300 hover:text-sky-200 transition">
                <svg class="h-3.5 w-3.5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                <span>Office Map</span>
            </a>
            <span class="hidden sm:inline text-white/25">|</span>
            <a href="mailto:{{ $email }}" class="inline-flex items-center gap-1.5 text-slate-200 hover:text-white transition">
                <svg class="h-3.5 w-3.5 shrink-0 text-emerald-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                <span>{{ $email }}</span>
            </a>
            <span class="hidden md:inline text-white/25">|</span>
            <span class="hidden md:inline text-slate-300">Gov. Lic. No: <strong class="text-white font-semibold">{{ $licenseNo }}</strong></span>
        </div>

        <div class="flex flex-wrap items-center gap-2.5">
            <button type="button" @click="trackModalOpen = true"
                    class="inline-flex items-center gap-1.5 rounded-full bg-white/10 px-3 py-1 text-xs font-semibold text-sky-300 hover:bg-white/20 hover:text-white transition">
                <svg class="h-3.5 w-3.5 text-[var(--phr-accent)]" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                <span>Track CV</span>
            </button>

            @auth
                <a href="{{ auth()->user()->dashboardRoute() }}" class="rounded-full bg-emerald-500/20 px-3 py-1 text-xs font-semibold text-emerald-300 hover:bg-emerald-500/30 transition">
                    Portal
                </a>
            @endauth

            <button type="button"
                    @click="$store.theme.toggle()"
                    class="flex h-7 w-7 items-center justify-center rounded-full bg-white/10 text-amber-300 hover:bg-white/20 transition"
                    aria-label="Toggle color theme"
                    title="Toggle Light / Dark Theme">
                <svg x-show="$store.theme.current === 'light'" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"/></svg>
                <svg x-show="$store.theme.current === 'dark'" x-cloak class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
            </button>
        </div>
    </div>
</div>

<!-- Sticky Navigation with PHR Brand Logo Gradient Surface -->
<header x-data="{ mobileOpen: false, openDropdown: null }"
        class="sticky top-0 z-40 border-b border-[var(--phr-border)] bg-gradient-to-r from-emerald-50/95 via-white/95 to-sky-50/95 dark:from-slate-950/95 dark:via-[#0b1f16]/95 dark:to-[#0d2240]/95 text-[var(--phr-text)] shadow-sm sm:backdrop-blur-md">
    <div class="h-1.5 w-full bg-gradient-to-r from-[#0B5F16] via-[#0D47A1] to-[#FF7A2F]"></div>
    <div class="phr-container flex h-[74px] items-center justify-between gap-4">
        <a href="{{ route('home') }}" class="flex items-center shrink-0">
            <img src="{{ $logoUrl }}" alt="Pashupati HR Solution Pvt. Ltd." width="150" height="44" class="h-11 w-auto object-contain">
        </a>

        <!-- Desktop Menu (Zero duplicate links) -->
        <nav class="hidden lg:flex items-center gap-6 xl:gap-7 text-sm font-semibold" aria-label="Primary Navigation">
            <a href="{{ route('home') }}" class="py-2 hover:text-[var(--phr-primary)] transition {{ request()->routeIs('home') ? 'text-[var(--phr-primary)]' : '' }}">
                Home
            </a>

            <!-- Who We Are Dropdown -->
            <div class="relative" @mouseenter="openDropdown = 'who'" @mouseleave="openDropdown = null">
                <button type="button" @click="openDropdown = openDropdown === 'who' ? null : 'who'"
                        class="inline-flex items-center gap-1 py-2 hover:text-[var(--phr-primary)] transition"
                        :aria-expanded="openDropdown === 'who'">
                    <span>Who We Are</span>
                    <svg class="h-3.5 w-3.5 transition-transform" :class="openDropdown === 'who' ? 'rotate-180' : ''" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                </button>
                <div x-show="openDropdown === 'who'" x-transition x-cloak class="absolute left-0 top-full pt-1 w-56">
                    <div class="rounded-xl border border-[var(--phr-border)] bg-[var(--phr-surface)] py-2 text-[var(--phr-text)] shadow-2xl">
                        <a href="{{ route('about') }}" class="block px-4 py-2.5 text-sm hover:bg-[var(--phr-primary-soft)] hover:text-[var(--phr-primary)]">About Us</a>
                        <a href="{{ route('vision-mission') }}" class="block px-4 py-2.5 text-sm hover:bg-[var(--phr-primary-soft)] hover:text-[var(--phr-primary)]">Vision & Mission</a>
                        <a href="{{ route('board-messages') }}" class="block px-4 py-2.5 text-sm hover:bg-[var(--phr-primary-soft)] hover:text-[var(--phr-primary)]">Message from Board</a>
                        <a href="{{ route('team') }}" class="block px-4 py-2.5 text-sm hover:bg-[var(--phr-primary-soft)] hover:text-[var(--phr-primary)]">Management Team</a>
                    </div>
                </div>
            </div>

            <!-- Recruitment Services Dropdown -->
            <div class="relative" @mouseenter="openDropdown = 'services'" @mouseleave="openDropdown = null">
                <button type="button" @click="openDropdown = openDropdown === 'services' ? null : 'services'"
                        class="inline-flex items-center gap-1 py-2 hover:text-[var(--phr-primary)] transition"
                        :aria-expanded="openDropdown === 'services'">
                    <span>Our Services</span>
                    <svg class="h-3.5 w-3.5 transition-transform" :class="openDropdown === 'services' ? 'rotate-180' : ''" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                </button>
                <div x-show="openDropdown === 'services'" x-transition x-cloak class="absolute left-0 top-full pt-1 w-60">
                    <div class="rounded-xl border border-[var(--phr-border)] bg-[var(--phr-surface)] py-2 text-[var(--phr-text)] shadow-2xl">
                        <a href="{{ route('services') }}" class="block px-4 py-2.5 text-sm hover:bg-[var(--phr-primary-soft)] hover:text-[var(--phr-primary)]">PHR's Services</a>
                        <a href="{{ route('countries') }}" class="block px-4 py-2.5 text-sm hover:bg-[var(--phr-primary-soft)] hover:text-[var(--phr-primary)]">Global Reach & Countries</a>
                        <a href="{{ route('sectors') }}" class="block px-4 py-2.5 text-sm hover:bg-[var(--phr-primary-soft)] hover:text-[var(--phr-primary)]">Sectors We Reach</a>
                    </div>
                </div>
            </div>

            <a href="{{ route('vacancies.index') }}" class="py-2 hover:text-[var(--phr-primary)] transition {{ request()->routeIs('vacancies.*') ? 'text-[var(--phr-primary)]' : '' }}">
                Job Demands
            </a>
            <a href="{{ route('gallery') }}" class="py-2 hover:text-[var(--phr-primary)] transition {{ request()->routeIs('gallery') ? 'text-[var(--phr-primary)]' : '' }}">
                Gallery
            </a>
            <a href="{{ route('documents') }}" class="py-2 hover:text-[var(--phr-primary)] transition {{ request()->routeIs('documents') ? 'text-[var(--phr-primary)]' : '' }}">
                Documents
            </a>
        </nav>

        <!-- Desktop CTA + Phone -->
        <div class="hidden lg:flex items-center gap-4 shrink-0">
            <a href="tel:{{ preg_replace('/[^+\d]/', '', $phonePrimary) }}" class="hidden xl:inline-flex items-center gap-1.5 text-xs font-semibold text-[var(--phr-text-muted)] hover:text-[var(--phr-primary)] transition">
                <svg class="h-3.5 w-3.5 text-[var(--phr-primary)]" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                <span>{{ $phonePrimary }}</span>
            </a>
            <a href="{{ route('contact') }}" class="phr-btn-accent text-xs sm:text-sm py-2.5 px-5">
                Contact Us
            </a>
        </div>

        <!-- Mobile Menu Toggle -->
        <button type="button" @click="mobileOpen = !mobileOpen"
                class="lg:hidden rounded-lg p-2 text-[var(--phr-text)] hover:bg-[var(--phr-bg-alt)]"
                aria-label="Toggle mobile menu"
                :aria-expanded="mobileOpen">
            <svg x-show="!mobileOpen" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
            <svg x-show="mobileOpen" x-cloak class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
        </button>
    </div>

    <!-- Mobile Navigation Drawer -->
    <div x-show="mobileOpen" x-transition.opacity.duration.150ms x-cloak class="lg:hidden border-t border-[var(--phr-border)] bg-[var(--phr-surface)] px-5 py-5 space-y-2 text-sm">
        <a href="{{ route('home') }}" class="block rounded-lg px-3 py-2 font-semibold hover:bg-[var(--phr-primary-soft)]">Home</a>
        <div class="border-t border-[var(--phr-border)] pt-2">
            <p class="px-3 py-1 text-xs uppercase tracking-wider text-[var(--phr-primary)] font-bold">Who We Are</p>
            <a href="{{ route('about') }}" class="block rounded-lg px-3 py-2 hover:bg-[var(--phr-primary-soft)]">About Us</a>
            <a href="{{ route('vision-mission') }}" class="block rounded-lg px-3 py-2 hover:bg-[var(--phr-primary-soft)]">Vision & Mission</a>
            <a href="{{ route('board-messages') }}" class="block rounded-lg px-3 py-2 hover:bg-[var(--phr-primary-soft)]">Message from Board</a>
            <a href="{{ route('team') }}" class="block rounded-lg px-3 py-2 hover:bg-[var(--phr-primary-soft)]">Management Team</a>
        </div>
        <div class="border-t border-[var(--phr-border)] pt-2">
            <p class="px-3 py-1 text-xs uppercase tracking-wider text-[var(--phr-primary)] font-bold">Recruitment</p>
            <a href="{{ route('services') }}" class="block rounded-lg px-3 py-2 hover:bg-[var(--phr-primary-soft)]">PHR's Services</a>
            <a href="{{ route('countries') }}" class="block rounded-lg px-3 py-2 hover:bg-[var(--phr-primary-soft)]">Global Reach & Countries</a>
            <a href="{{ route('sectors') }}" class="block rounded-lg px-3 py-2 hover:bg-[var(--phr-primary-soft)]">Sectors We Reach</a>
            <a href="{{ route('vacancies.index') }}" class="block rounded-lg px-3 py-2 hover:bg-[var(--phr-primary-soft)]">Job Demands</a>
        </div>
        <div class="border-t border-[var(--phr-border)] pt-2">
            <a href="{{ route('gallery') }}" class="block rounded-lg px-3 py-2 hover:bg-[var(--phr-primary-soft)]">Gallery</a>
            <a href="{{ route('documents') }}" class="block rounded-lg px-3 py-2 hover:bg-[var(--phr-primary-soft)]">Brochure & Documents</a>
            <a href="{{ route('track') }}" class="block rounded-lg px-3 py-2 hover:bg-[var(--phr-primary-soft)]">Track CV Status</a>
        </div>
        <div class="pt-3 flex flex-col gap-2">
            <a href="{{ route('contact') }}" class="phr-btn-accent w-full text-center">Contact Us</a>
            <a href="{{ route('login') }}" class="block rounded-full border border-[var(--phr-border-strong)] px-4 py-2 text-center font-semibold hover:bg-[var(--phr-bg-alt)]">Staff / Agent Portal</a>
        </div>
    </div>
</header>
