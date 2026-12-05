<x-layouts.public
    title="Countries We Serve | Pashupati HR Solution Pvt. Ltd."
    description="Pashupati HR Solution supplies skilled and semi-skilled Nepalese manpower to Saudi Arabia, Qatar, UAE, Kuwait, Oman, Malaysia, Japan, and worldwide."
    :schemas="$schemas">

    <x-public.page-hero
        title="Our Global Reach"
        subtitle="Pashupati HR Solution proudly supplies skilled, semi-skilled, and general manpower to leading employers across international destinations."
        badge="Global Placement"
        image="images/world.webp"
        :breadcrumbs="[['name' => 'Countries']]" />

    <section class="py-20 reveal-on-scroll">
        <div class="phr-container">
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-7">
                @foreach($countries as $country)
                    <article class="phr-card phr-card-hover p-7 flex flex-col items-center text-center">
                        <x-public.country-flag :code="$country->iso_code" class="mb-4 h-14 w-20 rounded-xl shadow-md border border-black/10 overflow-hidden" />
                        <h2 class="text-xl font-bold text-[var(--phr-text)]">{{ $country->name }}</h2>
                        @if($country->description)
                            <p class="mt-2 text-sm leading-relaxed text-[var(--phr-text-muted)]">{{ $country->description }}</p>
                        @endif
                        @if($country->key_sectors)
                            <p class="mt-4 pt-3 border-t border-[var(--phr-border)] text-xs font-medium text-[var(--phr-primary)] w-full">
                                Key Sectors: {{ $country->key_sectors }}
                            </p>
                        @endif
                    </article>
                @endforeach

                <article class="phr-card phr-card-hover p-7 bg-gradient-to-br from-[#0B5F16] to-[#0D47A1] text-white border-0 flex flex-col items-center text-center justify-between">
                    <div class="flex flex-col items-center">
                        <div class="mb-4 flex h-14 w-14 items-center justify-center rounded-2xl bg-white/15">
                            <svg class="h-8 w-8 text-emerald-200" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        </div>
                        <h2 class="text-xl font-bold">Globally</h2>
                        <p class="mt-2 text-sm text-emerald-100">
                            Partnering with employers across Europe, the Middle East, and Asia through regional co-partners in Bangladesh, Sri Lanka, India, and Pakistan.
                        </p>
                    </div>
                    <a href="{{ route('contact') }}" class="mt-5 inline-block text-sm font-bold text-amber-300 hover:underline">
                        Request International Recruitment &rarr;
                    </a>
                </article>
            </div>
        </div>
    </section>
</x-layouts.public>
