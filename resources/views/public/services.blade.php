<x-layouts.public
    title="Our Recruitment Services | Pashupati HR Solution Pvt. Ltd."
    description="End-to-end overseas recruitment services: talent sourcing, trade testing, legal documentation, pre-departure training, and post-deployment support."
    :schemas="$schemas">

    <x-public.page-hero
        title="Our Recruitment Services"
        subtitle="We provide end-to-end overseas recruitment solutions designed to meet international employer requirements while safeguarding worker welfare, compliance, and long-term success."
        badge="End-to-End Manpower Solutions"
        image="images/recp.webp"
        :breadcrumbs="[['name' => 'Our Services']]" />

    <section class="py-20 reveal-on-scroll">
        <div class="phr-container">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-7">
                @foreach($services as $service)
                    <article class="phr-card phr-card-hover p-7 flex flex-col">
                        @if($service->imageUrl())
                            <div class="mb-5 flex h-14 w-14 items-center justify-center rounded-2xl bg-[var(--phr-primary-soft)] p-2.5">
                                <img src="{{ $service->imageUrl() }}" alt="{{ $service->title }}" loading="lazy" class="h-10 w-10 object-contain">
                            </div>
                        @endif
                        <h2 class="text-lg font-bold text-[var(--phr-primary)] mb-2">{{ $service->title }}</h2>
                        <p class="text-sm leading-relaxed text-[var(--phr-text-muted)]">{{ $service->short_description }}</p>
                        @if($service->description)
                            <p class="mt-3 pt-3 border-t border-[var(--phr-border)] text-xs leading-relaxed text-[var(--phr-text-muted)]">
                                {{ $service->description }}
                            </p>
                        @endif
                    </article>
                @endforeach
            </div>

            <!-- 6-Step Recruitment Process -->
            <div class="mt-16 phr-card p-8 sm:p-12">
                <h2 class="text-center text-2xl sm:text-3xl font-extrabold text-[var(--phr-primary)] mb-10">Our Recruitment Process</h2>
                @php($steps = ['Sourcing', 'Screening', 'Documentation', 'Training', 'Deployment', 'Support'])
                <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-6 text-center">
                    @foreach($steps as $index => $step)
                        <div>
                            <div class="mx-auto mb-3 flex h-14 w-14 items-center justify-center rounded-full bg-gradient-to-br from-[#0B5F16] to-[#22C55E] text-lg font-extrabold text-white shadow-md">
                                {{ $index + 1 }}
                            </div>
                            <p class="font-bold text-sm text-[var(--phr-text)]">{{ $step }}</p>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </section>
</x-layouts.public>
