<x-layouts.public
    :title="$page?->meta_title ?? 'About Us | Pashupati HR Solution Pvt. Ltd.'"
    :description="$page?->meta_description ?? 'Learn about Pashupati HR Solution Pvt. Ltd., established in 2073 B.S. under License No. 1400/074/075.'"
    :schemas="$schemas">

    <x-public.page-hero
        :title="$page?->title ?? 'About Pashupati HR Solution'"
        :subtitle="$page?->subtitle ?? 'Trusted manpower recruitment and HR solutions provider, committed to ethical recruitment and global workforce excellence.'"
        badge="Gov. Lic. No: {{ $siteSettings['license_number'] ?? '1400/074/075' }}"
        image="images/buli.webp"
        :breadcrumbs="[['name' => 'About Us']]" />

    <section class="py-20 reveal-on-scroll">
        <div class="phr-container grid grid-cols-1 lg:grid-cols-12 gap-12 items-start">
            <div class="lg:col-span-7 space-y-5">
                <h2 class="text-3xl font-extrabold text-[var(--phr-primary)]">Who Are We?</h2>
                <div class="space-y-4 text-base leading-relaxed text-[var(--phr-text-secondary)]">
                    @if($page?->content)
                        {!! $page->content !!}
                    @else
                        <p>Pashupati HR Solution Pvt. Ltd. is a trustworthy manpower recruiting agency established under the Company Act 2021 and Foreign Employment Act, 2042 B.S. (1985 A.D.) and Regulation 2056 B.S. (1999 A.D.) under the license Number: 1400/074/075.</p>
                        <p>Pashupati HR Solution Pvt. Ltd. was established in 2073 B.S. (2016 A.D.) with a vision and goal to explore employment opportunities abroad for qualified and deserving individuals from Nepal.</p>
                    @endif
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 pt-4">
                    <div class="phr-card p-5">
                        <p class="text-xs font-semibold uppercase text-[var(--phr-text-muted)]">License No.</p>
                        <p class="mt-1 text-lg font-extrabold text-[var(--phr-primary)]">{{ $siteSettings['license_number'] ?? '1400/074/075' }}</p>
                    </div>
                    <div class="phr-card p-5">
                        <p class="text-xs font-semibold uppercase text-[var(--phr-text-muted)]">Registration No.</p>
                        <p class="mt-1 text-lg font-extrabold text-[var(--phr-secondary)]">{{ $siteSettings['registration_number'] ?? '175331/074/075' }}</p>
                    </div>
                    <div class="phr-card p-5">
                        <p class="text-xs font-semibold uppercase text-[var(--phr-text-muted)]">PAN No.</p>
                        <p class="mt-1 text-lg font-extrabold text-[var(--phr-accent)]">{{ $siteSettings['pan_number'] ?? '606882402' }}</p>
                    </div>
                </div>
            </div>

            <div class="lg:col-span-5 space-y-5">
                <div class="phr-card overflow-hidden">
                    <img src="{{ asset('images/building.webp') }}" alt="Pashupati HR Solution Office" loading="lazy" class="w-full h-64 object-cover">
                    <div class="p-6">
                        <h3 class="text-lg font-bold text-[var(--phr-text)]">Kathmandu Head Office & Itahari Branch</h3>
                        <p class="mt-2 text-sm text-[var(--phr-text-muted)]">
                            Head Office: {{ $siteSettings['head_office_address'] ?? 'Battisputali-9 (Bijay Chowk), Gaushala, Kathmandu, Nepal' }}
                        </p>
                        <p class="mt-1 text-sm text-[var(--phr-text-muted)]">
                            Branch Office: {{ $siteSettings['branch_office_address'] ?? 'Itahari, Sunsari, Nepal' }}
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Why Choose Us -->
    <section class="py-20 bg-[var(--phr-bg-alt)] border-t border-[var(--phr-border)]">
        <div class="phr-container">
            <h2 class="text-center text-3xl font-extrabold text-[var(--phr-text)] mb-12">Why Choose Us</h2>
            @php
                $pillars = [
                    ['title' => 'Government Authorized', 'desc' => 'Fully licensed and regulated by the Government of Nepal.'],
                    ['title' => 'Industry Expertise', 'desc' => 'Proven experience in global recruitment services since 2016.'],
                    ['title' => 'Extensive Talent Pool', 'desc' => 'Access to skilled professionals across diverse sectors.'],
                    ['title' => 'Ethical Practices', 'desc' => 'Transparent hiring processes and worker welfare focused.'],
                    ['title' => 'End-to-End Services', 'desc' => 'From sourcing to deployment, we manage everything.'],
                    ['title' => 'Client-Centric Approach', 'desc' => 'Customized workforce solutions tailored to client needs.'],
                ];
            @endphp
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach($pillars as $p)
                    <div class="phr-card phr-card-hover p-7 text-center">
                        <div class="mx-auto mb-4 flex h-12 w-12 items-center justify-center rounded-full bg-[var(--phr-primary-soft)] text-[var(--phr-primary)] font-bold">✓</div>
                        <h3 class="text-lg font-bold text-[var(--phr-text)]">{{ $p['title'] }}</h3>
                        <p class="mt-2 text-sm text-[var(--phr-text-muted)]">{{ $p['desc'] }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
</x-layouts.public>
