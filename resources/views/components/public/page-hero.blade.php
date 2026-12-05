@props([
    'title',
    'subtitle' => null,
    'badge' => null,
    'image' => 'images/recp.webp',
    'breadcrumbs' => [],
])

@if($breadcrumbs)
    <div class="bg-[var(--phr-bg)] border-b border-[var(--phr-border)] py-3.5">
        <div class="phr-container">
            <nav aria-label="Breadcrumb" class="flex flex-wrap items-center gap-2.5 text-xs sm:text-sm font-semibold">
                <a href="{{ route('home') }}"
                   class="inline-flex items-center gap-1.5 rounded-full bg-[var(--phr-surface)] px-4 py-1.5 text-[var(--phr-primary)] shadow-sm border border-[var(--phr-border)] hover:border-[var(--phr-primary)] transition">
                    <svg class="h-3.5 w-3.5 shrink-0" fill="currentColor" viewBox="0 0 20 20"><path d="M10.707 2.293a1 1 0 00-1.414 0l-7 7a1 1 0 001.414 1.414L4 10.414V17a1 1 0 001 1h2a1 1 0 001-1v-2a1 1 0 011-1h2a1 1 0 011 1v2a1 1 0 001 1h2a1 1 0 001-1v-6.586l.293.293a1 1 0 001.414-1.414l-7-7z"/></svg>
                    <span>Home</span>
                </a>

                @foreach($breadcrumbs as $item)
                    <svg class="h-3.5 w-3.5 text-[var(--phr-text-muted)] shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                    @if(!empty($item['url']) && !$loop->last)
                        <a href="{{ $item['url'] }}"
                           class="inline-flex items-center gap-1.5 rounded-full bg-[var(--phr-surface)] px-4 py-1.5 text-[var(--phr-text)] shadow-sm border border-[var(--phr-border)] hover:border-[var(--phr-primary)] transition">
                            {{ $item['name'] }}
                        </a>
                    @else
                        <span aria-current="page"
                              class="inline-flex items-center gap-1.5 rounded-full bg-gradient-to-r from-[#0B5F16] to-[#10B981] px-4 py-1.5 text-white shadow-sm">
                            <svg class="h-3.5 w-3.5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            <span>{{ $item['name'] }}</span>
                        </span>
                    @endif
                @endforeach
            </nav>
        </div>
    </div>
@endif

<section class="relative overflow-hidden bg-slate-950 py-16 sm:py-20 text-white">
    <img src="{{ asset($image) }}" alt="" aria-hidden="true"
         class="absolute inset-0 h-full w-full object-cover opacity-30 blur-[2px] scale-105">
    <div class="absolute inset-0 bg-gradient-to-br from-slate-950/90 via-[#064E2C]/80 to-slate-950/90"></div>

    <div class="phr-container relative z-10 phr-hero-animate">
        @if($badge)
            <span class="inline-flex items-center gap-2 rounded-full bg-white/10 px-3.5 py-1 text-xs font-semibold uppercase tracking-wider text-emerald-300 ring-1 ring-white/20 mb-4">
                {{ $badge }}
            </span>
        @endif

        <h1 class="text-3xl sm:text-4xl lg:text-5xl font-extrabold tracking-tight text-white max-w-3xl">
            {{ $title }}
        </h1>

        @if($subtitle)
            <p class="mt-4 max-w-2xl text-base sm:text-lg leading-relaxed text-slate-200">
                {{ $subtitle }}
            </p>
        @endif
    </div>
</section>
