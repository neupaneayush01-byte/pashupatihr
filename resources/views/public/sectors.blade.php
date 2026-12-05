<x-layouts.public
    title="Sectors We Serve | Pashupati HR Solution Pvt. Ltd."
    description="Manpower supply across Construction, Hospitality, Manufacturing, Oil & Gas, Logistics, Facility Management, Healthcare, and Agriculture."
    :schemas="$schemas">

    <x-public.page-hero
        title="Sectors We Serve"
        subtitle="Pashupati HR Solution provides skilled, semi-skilled, and general manpower across diverse international industries."
        badge="Industry Categories"
        image="images/recp.webp"
        :breadcrumbs="[['name' => 'Sectors']]" />

    <section class="py-20 reveal-on-scroll">
        <div class="phr-container grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-7">
            @foreach($sectors as $sector)
                <article class="phr-card phr-card-hover p-7 flex flex-col border-t-4 border-t-[var(--phr-primary)]">
                    <div class="mb-4 flex h-12 w-12 items-center justify-center rounded-2xl bg-[var(--phr-primary-soft)] text-[var(--phr-primary)]">
                        @switch($sector->icon)
                            @case('hard-hat')
                                <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M2 18h20M4 18v-2a8 8 0 0116 0v2M10 8V5a2 2 0 114 0v3"/></svg>
                                @break
                            @case('building-hotel')
                                <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M3 21h18M5 21V7a2 2 0 012-2h10a2 2 0 012 2v14M9 9h2m2 0h2m-6 4h2m2 0h2m-5 8v-4h2v4"/></svg>
                                @break
                            @case('factory')
                                <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M3 21V10l6 4v-4l6 4V6h6v15H3z"/></svg>
                                @break
                            @case('flame')
                                <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M12 3c2.5 3.5 5 6.2 5 10a5 5 0 11-10 0c0-2.1 1-4 2.5-5.6.4 1.6 1.2 2.4 2.5 2.4 0-2.5-.5-4.4 0-6.8z"/></svg>
                                @break
                            @case('truck')
                                <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M1 3h14v13H1V3zm14 5h4l3 3v5h-7V8zm-8 10a2 2 0 11-4 0 2 2 0 014 0zm13 0a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                                @break
                            @case('shield')
                                <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M12 3l8 4v5c0 5.25-3.4 9.74-8 11-4.6-1.26-8-5.75-8-11V7l8-4zm-2.5 9.5l1.75 1.75 3.75-4"/></svg>
                                @break
                            @case('heart-pulse')
                                <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M4.318 6.318a4.5 4.5 0 016.364 0L12 7.636l1.318-1.318a4.5 4.5 0 116.364 6.364L12 20.364 4.318 12.682a4.5 4.5 0 010-6.364zM7 12h2l1.5-2.5 2 5 1.5-2.5H17"/></svg>
                                @break
                            @case('sprout')
                                <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M12 21V11m0 0C12 7 9 4 4 4c0 5 3 8 8 7zm0 2c0-4 3-7 8-7 0 5-3 8-8 7z"/></svg>
                                @break
                            @default
                                <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M3 7h18v12H3V7zm5 0V5a2 2 0 012-2h4a2 2 0 012 2v2"/></svg>
                        @endswitch
                    </div>
                    <h2 class="text-lg font-bold text-[var(--phr-primary)]">{{ $sector->name }}</h2>
                    <p class="mt-2.5 text-sm leading-relaxed text-[var(--phr-text-muted)]">{{ $sector->description }}</p>
                    @if($sector->roles_list)
                        <div class="mt-4 pt-3 border-t border-[var(--phr-border)] text-xs leading-relaxed text-[var(--phr-text-secondary)]">
                            <strong class="block text-[var(--phr-secondary)] mb-1">Key Categories:</strong>
                            {{ $sector->roles_list }}
                        </div>
                    @endif
                </article>
            @endforeach
        </div>
    </section>
</x-layouts.public>
