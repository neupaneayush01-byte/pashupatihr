@props(['siteSettings' => []])
@php
    $logoUrl = !empty($siteSettings['footer_logo']) ? asset(ltrim($siteSettings['footer_logo'], '/')) : asset('images/phr-logo-transparent.png');
    $footerAbout = $siteSettings['footer_about'] ?? 'Pashupati HR Solution Pvt. Ltd. is a pioneer in recruitment and deployment of Nepalese Human Resources abroad, connecting skilled, semi-skilled, and professional manpower with global opportunities.';
    $phonePrimary = $siteSettings['phone_primary'] ?? '+977-01-5923100';
    $phoneSecondary = $siteSettings['phone_secondary'] ?? '+977-9700196777';
    $email = $siteSettings['email'] ?? 'pashupatihr17@gmail.com';
    $address = $siteSettings['head_office_address'] ?? 'Battisputali-9 (Bijay Chowk), Gaushala, Kathmandu, Nepal';
    $branch = $siteSettings['branch_office_address'] ?? 'Itahari, Sunsari, Nepal';
    $licenseNo = $siteSettings['license_number'] ?? '1400/074/075';
    $regNo = $siteSettings['registration_number'] ?? '175331/074/075';
    $panNo = $siteSettings['pan_number'] ?? '606882402';
    $mapUrl = $siteSettings['map_embed_url'] ?? '';
    $instagram = $siteSettings['instagram_url'] ?? 'https://www.instagram.com/pashupatihr17/';
    $tiktok = $siteSettings['tiktok_url'] ?? 'https://www.tiktok.com/@pashupatihr';
    $creditName = $siteSettings['footer_credit_name'] ?? 'Ayush Neupane';
    $creditUrl = $siteSettings['footer_credit_url'] ?? 'https://ayushneupane13.com.np/';
@endphp

<footer id="office-map" class="bg-[#091D0D] text-slate-300 border-t border-white/10">
    <div class="phr-container py-14 grid grid-cols-1 gap-10 md:grid-cols-2 lg:grid-cols-4">
        <!-- Brand Column -->
        <div class="space-y-4">
            <div class="inline-block rounded-xl bg-white/95 p-2.5 shadow-sm">
                <img src="{{ $logoUrl }}" alt="Pashupati HR Solution Pvt. Ltd." width="144" height="42" loading="lazy" class="h-10 w-auto object-contain">
            </div>
            <p class="text-sm leading-relaxed text-slate-300">
                {{ $footerAbout }}
            </p>
            <div class="flex items-center gap-3 pt-1">
                <a href="{{ $instagram }}" target="_blank" rel="noopener noreferrer" aria-label="Instagram"
                   class="flex h-9 w-9 items-center justify-center rounded-full bg-emerald-600 text-white hover:bg-[var(--phr-accent)] transition">
                    <svg class="h-4 w-4" fill="currentColor" viewBox="0 0 24 24"><path d="M7.75 2h8.5A5.75 5.75 0 0122 7.75v8.5A5.75 5.75 0 0116.25 22h-8.5A5.75 5.75 0 012 16.25v-8.5A5.75 5.75 0 017.75 2zm0 2A3.75 3.75 0 004 7.75v8.5A3.75 3.75 0 007.75 20h8.5A3.75 3.75 0 0020 16.25v-8.5A3.75 3.75 0 0016.25 4h-8.5zm9.5 1.5a1 1 0 110 2 1 1 0 010-2zM12 7a5 5 0 110 10 5 5 0 010-10zm0 2a3 3 0 100 6 3 3 0 000-6z"/></svg>
                </a>
                <a href="{{ $tiktok }}" target="_blank" rel="noopener noreferrer" aria-label="TikTok"
                   class="flex h-9 w-9 items-center justify-center rounded-full bg-emerald-600 text-white hover:bg-[var(--phr-accent)] transition">
                    <svg class="h-4 w-4" fill="currentColor" viewBox="0 0 24 24"><path d="M19.59 6.69a4.83 4.83 0 01-3.77-4.25V2h-3.45v13.67a2.89 2.89 0 01-5.2 1.74 2.89 2.89 0 012.31-4.64 2.93 2.93 0 01.88.13V9.4a6.84 6.84 0 00-1-.05A6.33 6.33 0 005 20.1a6.34 6.34 0 0010.86-4.43v-7a8.16 8.16 0 004.77 1.52v-3.4a4.85 4.85 0 01-1-.1z"/></svg>
                </a>
            </div>
        </div>

        <!-- Company & Compliance -->
        <div>
            <h3 class="text-sm font-bold uppercase tracking-wider text-emerald-400 mb-4 border-l-2 border-sky-400 pl-2.5">Company & Policies</h3>
            <ul class="space-y-2.5 text-sm">
                <li><a href="{{ route('about') }}" class="hover:text-white transition">About Us</a></li>
                <li><a href="{{ route('vision-mission') }}" class="hover:text-white transition">Vision & Mission</a></li>
                <li><a href="{{ route('board-messages') }}" class="hover:text-white transition">Message from Board</a></li>
                <li><a href="{{ route('team') }}" class="hover:text-white transition">Management Team</a></li>
                <li><a href="{{ route('documents') }}" class="hover:text-white transition">Official Licenses & Brochure</a></li>
                <li><a href="{{ route('privacy') }}" class="hover:text-white transition">Privacy & Policy</a></li>
            </ul>
        </div>

        <!-- Recruitment & Portals -->
        <div>
            <h3 class="text-sm font-bold uppercase tracking-wider text-emerald-400 mb-4 border-l-2 border-sky-400 pl-2.5">Recruitment & Portals</h3>
            <ul class="space-y-2.5 text-sm">
                <li><a href="{{ route('services') }}" class="hover:text-white transition">Recruitment Services</a></li>
                <li><a href="{{ route('sectors') }}" class="hover:text-white transition">Sectors We Support</a></li>
                <li><a href="{{ route('countries') }}" class="hover:text-white transition">Global Reach</a></li>
                <li><a href="{{ route('vacancies.index') }}" class="hover:text-white transition">Job Demands</a></li>
                <li><a href="{{ route('track') }}" class="hover:text-white transition">Track CV Status</a></li>
                <li><a href="{{ route('login') }}" class="hover:text-white transition">Staff / Agent Portal</a></li>
            </ul>
        </div>

        <!-- Contact + Map -->
        <div class="space-y-3">
            <h3 class="text-sm font-bold uppercase tracking-wider text-emerald-400 mb-4 border-l-2 border-sky-400 pl-2.5">Contact & Location</h3>
            <p class="text-sm"><strong class="text-white">Head Office:</strong> {{ $address }}</p>
            <p class="text-sm"><strong class="text-white">Branch Office:</strong> {{ $branch }}</p>
            <p class="text-sm"><strong class="text-white">Phone:</strong> {{ $phonePrimary }} / {{ $phoneSecondary }}</p>
            <p class="text-sm"><strong class="text-white">Email:</strong> <a href="mailto:{{ $email }}" class="text-sky-300 hover:underline">{{ $email }}</a></p>

            @if($mapUrl)
                <div class="pt-2">
                    <iframe src="{{ $mapUrl }}" title="Pashupati HR Solution Head Office Map"
                            class="h-36 w-full rounded-xl border border-white/15 bg-slate-900"
                            loading="lazy" referrerpolicy="no-referrer-when-downgrade" allowfullscreen></iframe>
                </div>
            @endif
        </div>
    </div>

    <div class="border-t border-white/10 bg-[#051108]">
        <div class="phr-container py-5 flex flex-col sm:flex-row items-center justify-between gap-3 text-xs text-slate-400">
            <div>
                &copy; {{ date('Y') }} {{ $siteSettings['company_name'] ?? 'Pashupati HR Solution Pvt. Ltd.' }} All rights reserved.
                | Developed By
                <a href="{{ $creditUrl }}" target="_blank" rel="noopener noreferrer" class="font-bold text-[#22C55E] hover:underline">{{ $creditName }}</a> CAO.
            </div>
            <div class="flex flex-wrap items-center justify-center gap-4">
                <span>Gov. Lic. No: <strong class="text-slate-200">{{ $licenseNo }}</strong></span>
                <span>Reg. No: <strong class="text-slate-200">{{ $regNo }}</strong></span>
                <span>PAN: <strong class="text-slate-200">{{ $panNo }}</strong></span>
            </div>
        </div>
    </div>
</footer>
