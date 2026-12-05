@php
    $heroMediaType = $siteSettings['hero_media_type'] ?? 'image';
    $heroBgImage = !empty($siteSettings['hero_bg_image']) ? asset(ltrim($siteSettings['hero_bg_image'], '/')) : asset('images/building.webp');
    $heroBgVideo = !empty($siteSettings['hero_bg_video']) ? asset(ltrim($siteSettings['hero_bg_video'], '/')) : null;
    $heroBadge = $siteSettings['hero_badge'] ?? 'Government Authorized Recruitment Agency | Lic. No: 1400/074/075';
    $tagline = $siteSettings['company_tagline'] ?? 'Empowering Talents, Building Futures.';
    $heroDesc = $siteSettings['hero_description'] ?? 'We specialize in bridging the gap between skilled professionals and global employers through ethical, transparent, and comprehensive recruitment solutions.';
    $primaryCtaText = $siteSettings['hero_primary_cta_text'] ?? 'Learn More';
    $primaryCtaUrl = $siteSettings['hero_primary_cta_url'] ?? route('about');
    $secondaryCtaText = $siteSettings['hero_secondary_cta_text'] ?? 'Contact Us';
    $secondaryCtaUrl = $siteSettings['hero_secondary_cta_url'] ?? route('contact');

    $aboutImg = !empty($siteSettings['about_image']) ? asset(ltrim($siteSettings['about_image'], '/')) : asset('images/building.webp');
    $aboutPara1 = $siteSettings['about_summary'] ?? 'Pashupati HR Solution Pvt. Ltd. is a government-authorized recruitment agency of Nepal.';
    $aboutPara2 = $siteSettings['about_secondary'] ?? 'We specialize in overseas manpower recruitment across the Gulf, Middle East, Europe, and Asia.';

    $licenseNo = $siteSettings['license_number'] ?? '1400/074/075';
    $regNo = $siteSettings['registration_number'] ?? '175331/074/075';
    $panNo = $siteSettings['pan_number'] ?? '606882402';
@endphp

<x-layouts.public :schemas="$schemas">
    <!-- 1. Hero Section (Customizable Image OR Video Background) -->
    <section class="relative overflow-hidden bg-[#081C0C] text-white">
        @if($heroMediaType === 'video' && $heroBgVideo)
            <video src="{{ $heroBgVideo }}" autoplay muted loop playsinline preload="metadata" poster="{{ $heroBgImage }}"
                   class="absolute inset-0 h-full w-full object-cover opacity-75">
            </video>
        @else
            <img src="{{ $heroBgImage }}" alt="Pashupati HR Solution Pvt. Ltd."
                 width="1200" height="800" fetchpriority="high" decoding="sync"
                 class="absolute inset-0 h-full w-full object-cover object-center opacity-55">
        @endif
        <div class="absolute inset-0 bg-gradient-to-r from-[#061409]/75 via-[#0B3B15]/55 to-[#061409]/40"></div>

        <div class="phr-container relative z-10 py-20 sm:py-28 lg:py-32">
            <div class="max-w-3xl">
                <div class="inline-flex flex-wrap items-center gap-2 rounded-full bg-white/10 px-4 py-1.5 text-xs font-semibold text-emerald-300 ring-1 ring-white/20 backdrop-blur-sm mb-6">
                    <span>{{ $heroBadge }}</span>
                </div>

                <h1 class="text-4xl sm:text-5xl lg:text-6xl font-extrabold tracking-tight leading-[1.08] text-white">
                    {!! nl2br(e(str_replace(', ', ",\n", $tagline))) !!}
                </h1>

                <p class="mt-5 text-base sm:text-xl leading-relaxed text-slate-200 max-w-2xl">
                    {{ $heroDesc }}
                </p>

                <div class="mt-8 flex flex-wrap items-center gap-3.5">
                    <a href="{{ $primaryCtaUrl }}" class="phr-btn-accent text-sm sm:text-base px-7 py-3.5">
                        {{ $primaryCtaText }}
                    </a>
                    <a href="{{ $secondaryCtaUrl }}"
                       class="inline-flex items-center justify-center rounded-full bg-emerald-600 px-7 py-3.5 text-sm sm:text-base font-semibold text-white shadow-lg hover:bg-emerald-500 transition">
                        {{ $secondaryCtaText }}
                    </a>
                    <a href="{{ route('track') }}"
                       class="inline-flex items-center justify-center rounded-full border border-white/30 bg-white/10 px-6 py-3.5 text-sm font-semibold text-white backdrop-blur-sm hover:bg-white/20 transition">
                        Track CV Status
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- 2. About the Company -->
    <section class="py-12 sm:py-20 lg:py-24">
        <div class="phr-container grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-14 items-center">
            <div class="lg:col-span-5 reveal-on-scroll">
                <div class="relative overflow-hidden rounded-3xl shadow-xl border border-[var(--phr-border)] bg-slate-100">
                    <img src="{{ $aboutImg }}" alt="Pashupati HR Solution Corporate Office Kathmandu"
                         width="800" height="560" loading="lazy" decoding="async" class="h-[320px] sm:h-[440px] w-full object-cover object-center">
                    <div class="absolute bottom-4 left-4 right-4 rounded-xl bg-slate-950/85 px-4 py-2.5 text-xs text-white backdrop-blur-sm">
                        <strong class="text-emerald-400">Kathmandu Head Office</strong> &bull; {{ $siteSettings['head_office_address'] ?? 'Battisputali-9, Gaushala' }}
                    </div>
                </div>
            </div>

            <div class="lg:col-span-7 space-y-5 reveal-on-scroll">
                <span class="inline-block rounded-full bg-[var(--phr-primary)] px-4 py-1.5 text-xs font-bold uppercase tracking-wider text-white">
                    {{ $siteSettings['established_badge'] ?? 'Since 2016 (2073 B.S.)' }}
                </span>

                <h2 class="text-3xl sm:text-4xl font-extrabold tracking-tight text-[var(--phr-primary)]">
                    {{ $siteSettings['company_name'] ?? 'Pashupati HR Solution Pvt. Ltd.' }}
                </h2>

                <p class="text-base leading-relaxed text-[var(--phr-text-secondary)]">{{ $aboutPara1 }}</p>
                <p class="text-base leading-relaxed text-[var(--phr-text-secondary)]">{{ $aboutPara2 }}</p>

                <ul class="grid grid-cols-1 sm:grid-cols-2 gap-3 pt-2 text-sm font-medium text-[var(--phr-text)]">
                    <li class="flex items-center gap-2.5">
                        <span class="flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-[var(--phr-primary-soft)] text-[var(--phr-primary)] font-bold">✓</span>
                        <span>Government Authorized (Lic No: {{ $licenseNo }})</span>
                    </li>
                    <li class="flex items-center gap-2.5">
                        <span class="flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-[var(--phr-primary-soft)] text-[var(--phr-primary)] font-bold">✓</span>
                        <span>Ethical & Transparent Recruitment</span>
                    </li>
                    <li class="flex items-center gap-2.5">
                        <span class="flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-[var(--phr-primary-soft)] text-[var(--phr-primary)] font-bold">✓</span>
                        <span>International Standards & Compliance</span>
                    </li>
                    <li class="flex items-center gap-2.5">
                        <span class="flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-[var(--phr-primary-soft)] text-[var(--phr-primary)] font-bold">✓</span>
                        <span>End-to-End Workforce Solutions</span>
                    </li>
                </ul>

                <div class="pt-3 flex flex-wrap gap-3">
                    <a href="{{ route('about') }}" class="phr-btn-primary text-sm">Read Company Profile</a>
                    <a href="{{ route('vision-mission') }}"
                       class="inline-flex items-center rounded-full border border-[var(--phr-border-strong)] px-5 py-2.5 text-sm font-semibold hover:border-[var(--phr-primary)] hover:text-[var(--phr-primary)] transition">
                        Vision & Mission
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- 3. Verified Deployment Records -->
    <section class="phr-cv-section py-14 sm:py-20 bg-gradient-to-br from-[#0B5F16] via-[#0A4D18] to-[#063A17] text-white">
        <div class="phr-container">
            <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-2 mb-10">
                <div>
                    <span class="text-xs font-bold uppercase tracking-widest text-emerald-300">Verified Track Record</span>
                    <h2 class="mt-1 text-3xl font-extrabold text-white">Deployment Records</h2>
                </div>
                <p class="text-xs sm:text-sm text-emerald-100/90">Live deployment metrics synchronized with our candidate registry</p>
            </div>

            <div class="grid grid-cols-2 lg:grid-cols-4 gap-5">
                <div class="rounded-2xl border border-white/15 bg-white/10 p-5 sm:p-7 text-center sm:backdrop-blur-sm">
                    <div class="text-3xl sm:text-4xl font-extrabold text-white" data-counter-target="{{ $stats['total_candidates'] }}" data-counter-suffix="+">0</div>
                    <p class="mt-2 text-xs sm:text-sm font-medium text-emerald-100">Total Candidates</p>
                </div>
                <div class="rounded-2xl border border-white/15 bg-white/10 p-5 sm:p-7 text-center sm:backdrop-blur-sm">
                    <div class="text-3xl sm:text-4xl font-extrabold text-white" data-counter-target="{{ $stats['in_process'] }}" data-counter-suffix="+">0</div>
                    <p class="mt-2 text-xs sm:text-sm font-medium text-emerald-100">In Process</p>
                </div>
                <div class="rounded-2xl border border-white/15 bg-white/10 p-5 sm:p-7 text-center sm:backdrop-blur-sm">
                    <div class="text-3xl sm:text-4xl font-extrabold text-white" data-counter-target="{{ $stats['total_deployed'] }}" data-counter-suffix="+">0</div>
                    <p class="mt-2 text-xs sm:text-sm font-medium text-emerald-100">Candidates Deployed</p>
                </div>
                <div class="rounded-2xl border border-white/15 bg-white/10 p-5 sm:p-7 text-center sm:backdrop-blur-sm">
                    <div class="text-3xl sm:text-4xl font-extrabold text-white" data-counter-target="{{ $stats['total_countries'] }}" data-counter-suffix="+">0</div>
                    <p class="mt-2 text-xs sm:text-sm font-medium text-emerald-100">Countries Served</p>
                </div>
            </div>
        </div>
    </section>

    <!-- 4. Recruitment Services -->
    <section class="phr-cv-section py-14 sm:py-20 bg-[var(--phr-bg-alt)] border-b border-[var(--phr-border)]">
        <div class="phr-container">
            <div class="mx-auto max-w-2xl text-center mb-14">
                <span class="text-xs font-bold uppercase tracking-widest text-[var(--phr-accent)]">What We Deliver</span>
                <h2 class="mt-2 text-3xl sm:text-4xl font-extrabold text-[var(--phr-primary)]">{{ $siteSettings['services_heading'] ?? 'Our Recruitment Services' }}</h2>
                <p class="mt-3 text-base text-[var(--phr-text-muted)]">
                    {{ $siteSettings['services_subtitle'] ?? 'We provide end-to-end overseas recruitment solutions designed to meet international employer requirements while safeguarding worker welfare, compliance, and long-term success.' }}
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-7">
                @foreach($services as $service)
                    <article class="phr-card phr-card-hover p-7 flex flex-col reveal-on-scroll">
                        @if($service->imageUrl())
                            <div class="mb-5 flex h-14 w-14 items-center justify-center rounded-2xl bg-[var(--phr-primary-soft)] p-2.5">
                                <img src="{{ $service->imageUrl() }}" alt="{{ $service->title }}" width="44" height="44" loading="lazy" decoding="async" class="h-10 w-10 object-contain">
                            </div>
                        @endif
                        <h3 class="text-lg font-bold text-[var(--phr-primary)] mb-2">{{ $service->title }}</h3>
                        <p class="text-sm leading-relaxed text-[var(--phr-text-muted)] flex-1">{{ $service->short_description }}</p>
                    </article>
                @endforeach
            </div>

            <div class="mt-10 text-center">
                <a href="{{ route('services') }}" class="phr-btn-primary text-sm">View All Services & Process</a>
            </div>
        </div>
    </section>

    <!-- 5. Countries & Global Reach -->
    <section class="phr-cv-section py-14 sm:py-20">
        <div class="phr-container">
            <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-12">
                <div>
                    <span class="text-xs font-bold uppercase tracking-widest text-[var(--phr-secondary)]">International Destinations</span>
                    <h2 class="mt-2 text-3xl sm:text-4xl font-extrabold text-[var(--phr-text)]">{{ $siteSettings['countries_heading'] ?? 'Countries We Serve' }}</h2>
                </div>
                <a href="{{ route('countries') }}" class="text-sm font-bold text-[var(--phr-primary)] hover:underline">
                    Explore All Destinations &rarr;
                </a>
            </div>

            <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-5">
                @foreach($countries as $country)
                    <div class="phr-card phr-card-hover p-6 text-center reveal-on-scroll flex flex-col items-center">
                        <x-public.country-flag :code="$country->iso_code" class="mx-auto mb-3.5 h-12 w-16 rounded-lg shadow-sm border border-black/10 overflow-hidden" />
                        <h3 class="font-bold text-[var(--phr-text)]">{{ $country->name }}</h3>
                        @if($country->key_sectors)
                            <p class="mt-1.5 text-xs text-[var(--phr-text-muted)] line-clamp-2">{{ $country->key_sectors }}</p>
                        @endif
                    </div>
                @endforeach

                <a href="{{ route('countries') }}" class="rounded-2xl p-6 text-center flex flex-col items-center justify-center bg-gradient-to-br from-[#0B5F16] to-[#0D47A1] text-white shadow-md hover:-translate-y-1 transition">
                    <svg class="h-10 w-10 mb-2 text-emerald-200" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    <span class="text-xl font-extrabold mb-1">Globally</span>
                    <span class="text-xs text-emerald-100">Gulf, Middle East, Asia & Europe</span>
                </a>
            </div>
        </div>
    </section>

    <!-- 6. Latest Job Vacancies -->
    <section class="phr-cv-section py-14 sm:py-20 bg-[var(--phr-bg-alt)] border-y border-[var(--phr-border)]">
        <div class="phr-container">
            <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-10">
                <div>
                    <span class="text-xs font-bold uppercase tracking-widest text-[var(--phr-accent)]">Overseas Opportunities</span>
                    <h2 class="mt-2 text-3xl sm:text-4xl font-extrabold text-[var(--phr-text)]">Latest Job Vacancies</h2>
                </div>
                <a href="{{ route('vacancies.index') }}" class="text-sm font-bold text-[var(--phr-primary)] hover:underline">
                    Browse Vacancies &rarr;
                </a>
            </div>

            @if($vacancies->isNotEmpty())
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    @foreach($vacancies as $vacancy)
                        <article class="phr-card phr-card-hover p-6 flex flex-col">
                            <div class="flex items-center justify-between gap-2 mb-3">
                                <span class="rounded-full bg-[var(--phr-primary-soft)] px-3 py-1 text-xs font-bold text-[var(--phr-primary)]">{{ $vacancy->country }}</span>
                                <span class="text-xs font-semibold text-[var(--phr-text-muted)]">{{ $vacancy->positions_count }} Positions</span>
                            </div>
                            <h3 class="text-lg font-bold text-[var(--phr-text)]">{{ $vacancy->title }}</h3>
                            @if($vacancy->company_name)
                                <p class="mt-1 text-xs font-medium text-[var(--phr-text-muted)]">{{ $vacancy->company_name }}</p>
                            @endif
                            @if($vacancy->salary)
                                <p class="mt-3 text-sm font-bold text-[var(--phr-secondary)]">{{ $vacancy->currency }} {{ $vacancy->salary }}</p>
                            @endif
                            <p class="mt-3 text-sm text-[var(--phr-text-muted)] line-clamp-3 flex-1">{{ strip_tags($vacancy->description) }}</p>
                            <a href="{{ route('vacancies.show', $vacancy->slug) }}" class="mt-5 inline-flex items-center text-sm font-bold text-[var(--phr-primary)] hover:underline">
                                View Details &rarr;
                            </a>
                        </article>
                    @endforeach
                </div>
            @else
                <div class="phr-card p-8 sm:p-10 flex flex-col md:flex-row items-center justify-between gap-6">
                    <div class="max-w-2xl">
                        <h3 class="text-xl font-bold text-[var(--phr-text)]">Approved Employer Demands & Applicant Registration</h3>
                        <p class="mt-2 text-sm leading-relaxed text-[var(--phr-text-muted)]">
                            We continuously mobilize qualified Nepalese professionals across Engineering, Hospitality, Healthcare, Logistics, Facility Management, and Manufacturing. View our official demand documents or contact our Kathmandu recruitment desk for upcoming interviews.
                        </p>
                    </div>
                    <div class="flex flex-wrap gap-3 shrink-0">
                        <a href="{{ route('documents') }}" class="phr-btn-primary text-sm">View Demand Documents</a>
                        <a href="{{ route('contact') }}" class="phr-btn-accent text-sm">Submit Inquiry</a>
                    </div>
                </div>
            @endif
        </div>
    </section>

    <!-- 7. Why Choose Pashupati HR Solution -->
    <section class="phr-cv-section py-14 sm:py-20">
        <div class="phr-container">
            <div class="mx-auto max-w-2xl text-center mb-14">
                <span class="text-xs font-bold uppercase tracking-widest text-[var(--phr-primary)]">Our Commitment</span>
                <h2 class="mt-2 text-3xl sm:text-4xl font-extrabold text-[var(--phr-primary)]">{{ $siteSettings['why_choose_heading'] ?? 'Why Choose Pashupati HR Solution' }}</h2>
            </div>

            @php
                $whyItems = [
                    ['img' => 'govt.webp', 'title' => 'Government-Authorized & Compliant', 'desc' => "Licensed by the Government of Nepal (Lic. No. {$licenseNo}), we strictly adhere to national and international labor regulations."],
                    ['img' => 'brief.webp', 'title' => 'Proven Recruitment Expertise', 'desc' => 'Established in 2073 B.S. (2016 A.D.) delivering reliable manpower solutions across multiple industries and international markets.'],
                    ['img' => 'ppl.webp', 'title' => 'Extensive & Diverse Talent Pool', 'desc' => 'Access to skilled, semi-skilled, and unskilled manpower sourced through structured and ethical recruitment channels.'],
                    ['img' => 'set.webp', 'title' => 'End-to-End Recruitment Management', 'desc' => 'Complete handling of recruitment from sourcing and trade testing to visa stamping and deployment.'],
                    ['img' => 'shield.webp', 'title' => 'Ethical & Transparent Practices', 'desc' => 'Commitment to worker welfare, fair recruitment standards, and transparent communication at every stage.'],
                    ['img' => 'handsak.webp', 'title' => 'Client-Focused Workforce Solutions', 'desc' => 'Customized recruitment strategies designed to support long-term employer success and workforce stability.'],
                ];
            @endphp

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-7">
                @foreach($whyItems as $item)
                    <div class="phr-card phr-card-hover p-7 text-center reveal-on-scroll">
                        <img src="{{ asset('images/'.$item['img']) }}" alt="{{ $item['title'] }}" width="52" height="52" loading="lazy" decoding="async" class="mx-auto h-12 w-12 object-contain mb-4 rounded-lg">
                        <h3 class="text-lg font-bold text-[var(--phr-primary)] mb-2">{{ $item['title'] }}</h3>
                        <p class="text-sm leading-relaxed text-[var(--phr-text-muted)]">{{ $item['desc'] }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- 8. Leadership Team -->
    <section class="phr-cv-section py-14 sm:py-20 bg-[var(--phr-bg-alt)] border-y border-[var(--phr-border)]">
        <div class="phr-container">
            <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-12">
                <div>
                    <span class="text-xs font-bold uppercase tracking-widest text-[var(--phr-secondary)]">Executive Board</span>
                    <h2 class="mt-2 text-3xl sm:text-4xl font-extrabold text-[var(--phr-text)]">{{ $siteSettings['leadership_heading'] ?? 'Our Leadership Team' }}</h2>
                </div>
                <a href="{{ route('board-messages') }}" class="text-sm font-bold text-[var(--phr-primary)] hover:underline">
                    Read Board Messages &rarr;
                </a>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                @foreach($leadership as $leader)
                    <article class="phr-card phr-card-hover overflow-hidden reveal-on-scroll">
                        @if($leader->photoUrl())
                            <img src="{{ $leader->photoUrl() }}" alt="{{ $leader->name }}" width="400" height="320" loading="lazy" decoding="async"
                                 class="h-72 w-full object-cover object-top">
                        @endif
                        <div class="p-6 text-center">
                            <h3 class="text-lg font-bold text-[var(--phr-text)]">{{ $leader->name }}</h3>
                            <p class="mt-1 text-sm font-semibold text-[var(--phr-primary)]">{{ $leader->designation }}</p>
                            @if($leader->location)
                                <p class="mt-1 text-xs text-[var(--phr-text-muted)]">{{ $leader->location }}</p>
                            @endif
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    <!-- 9. Official Certifications & Registrations -->
    <section class="phr-cv-section py-14 sm:py-20">
        <div class="phr-container">
            <div class="mx-auto max-w-2xl text-center mb-12">
                <span class="text-xs font-bold uppercase tracking-widest text-[var(--phr-primary)]">Verified Credentials</span>
                <h2 class="mt-2 text-3xl sm:text-4xl font-extrabold text-[var(--phr-text)]">{{ $siteSettings['certifications_heading'] ?? 'Official Licenses & Certifications' }}</h2>
                <p class="mt-3 text-sm sm:text-base text-[var(--phr-text-muted)]">
                    Registered under License No. {{ $licenseNo }} (renewed through 2027 AD), Company Registration {{ $regNo }}, and PAN {{ $panNo }}.
                </p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                @foreach($certifications as $doc)
                    <a href="{{ $doc->fileUrl() }}" target="_blank" rel="noopener noreferrer"
                       class="phr-card phr-card-hover overflow-hidden flex flex-col group reveal-on-scroll">
                        @php
                            $thumb = pathinfo($doc->file_path, PATHINFO_FILENAME).'_thumb.webp';
                            $thumbUrl = file_exists(public_path('files/documents/'.$thumb)) ? asset('files/documents/'.$thumb) : $doc->fileUrl();
                        @endphp
                        <div class="bg-white p-4 h-52 w-full overflow-hidden flex items-center justify-center">
                            <img src="{{ $thumbUrl }}" alt="{{ $doc->title }}" width="320" height="200" loading="lazy" decoding="async"
                                 class="max-h-full max-w-full object-contain group-hover:scale-105 transition duration-300">
                        </div>
                        <div class="p-4 border-t border-[var(--phr-border)] text-center">
                            <h3 class="text-sm font-bold text-[var(--phr-text)]">{{ $doc->title }}</h3>
                            <span class="mt-1 inline-block text-xs font-semibold text-[var(--phr-primary)]">View Official Document &rarr;</span>
                        </div>
                    </a>
                @endforeach
            </div>
        </div>
    </section>

    <!-- 10. Team Gallery Preview -->
    <section class="phr-cv-section py-14 sm:py-20 bg-[var(--phr-bg-alt)] border-t border-[var(--phr-border)]">
        <div class="phr-container">
            <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-10">
                <div>
                    <span class="text-xs font-bold uppercase tracking-widest text-[var(--phr-accent)]">Inside PHR</span>
                    <h2 class="mt-2 text-3xl sm:text-4xl font-extrabold text-[var(--phr-primary)]">{{ $siteSettings['gallery_heading'] ?? 'Our Team at Work' }}</h2>
                </div>
                <a href="{{ route('gallery') }}" class="text-sm font-bold text-[var(--phr-primary)] hover:underline">
                    Full Gallery &rarr;
                </a>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                @foreach($gallery as $photo)
                    <figure class="phr-card phr-card-hover overflow-hidden reveal-on-scroll">
                        <img src="{{ $photo->imageUrl() }}" alt="{{ $photo->title }}" width="600" height="400" loading="lazy" decoding="async"
                             class="h-52 w-full object-cover">
                        <figcaption class="p-4">
                            <h3 class="text-sm font-bold text-[var(--phr-text)]">{{ $photo->title }}</h3>
                            @if($photo->caption)
                                <p class="mt-0.5 text-xs text-[var(--phr-text-muted)] line-clamp-1">{{ $photo->caption }}</p>
                            @endif
                        </figcaption>
                    </figure>
                @endforeach
            </div>
        </div>
    </section>

    <!-- 11. Contact & Enquiry CTA -->
    <section class="py-16 bg-gradient-to-r from-[#0B5F16] via-[#074219] to-[#0D47A1] text-white">
        <div class="phr-container flex flex-col lg:flex-row items-center justify-between gap-8">
            <div class="max-w-2xl text-center lg:text-left">
                <h2 class="text-2xl sm:text-3xl font-extrabold text-white">{{ $siteSettings['cta_banner_title'] ?? "Partner With Nepal's Trusted Manpower Recruitment Agency" }}</h2>
                <p class="mt-2 text-sm sm:text-base text-emerald-100">
                    {{ $siteSettings['cta_banner_subtitle'] ?? 'Need skilled professionals for your international operations, or checking your application progress? Our Kathmandu & Itahari teams are ready to assist.' }}
                </p>
            </div>
            <div class="flex flex-wrap items-center justify-center gap-4 shrink-0">
                <a href="{{ route('contact') }}" class="phr-btn-accent px-7 py-3.5 text-sm">Send an Enquiry</a>
                <a href="{{ route('track') }}" class="rounded-full border border-white/35 bg-white/10 px-6 py-3.5 text-sm font-semibold text-white hover:bg-white/20 transition">
                    Track Application
                </a>
            </div>
        </div>
    </section>
</x-layouts.public>
