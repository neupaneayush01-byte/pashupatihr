<x-layouts.public
    title="Media & Team Gallery | Pashupati HR Solution Pvt. Ltd."
    description="Explore photographs of Pashupati HR Solution teams, Kathmandu head office, and Itahari branch operations."
    :schemas="$schemas">

    <x-public.page-hero
        title="Media & Team Gallery"
        subtitle="Inside our Kathmandu head office, Itahari branch office, and recruitment operations."
        badge="Our People & Offices"
        image="images/g1.webp"
        :breadcrumbs="[['name' => 'Gallery']]" />

    <section class="py-16 reveal-on-scroll">
        <div class="phr-container">
            <div class="mb-10 flex flex-wrap items-center justify-center gap-3">
                <a href="{{ route('gallery') }}"
                   class="rounded-full px-5 py-2 text-sm font-semibold {{ !$activeCategory ? 'bg-[var(--phr-primary)] text-white' : 'border border-[var(--phr-border)] hover:border-[var(--phr-primary)]' }}">
                    All
                </a>
                <a href="{{ route('gallery', ['category' => 'team']) }}"
                   class="rounded-full px-5 py-2 text-sm font-semibold {{ $activeCategory === 'team' ? 'bg-[var(--phr-primary)] text-white' : 'border border-[var(--phr-border)] hover:border-[var(--phr-primary)]' }}">
                    Team
                </a>
                <a href="{{ route('gallery', ['category' => 'office']) }}"
                   class="rounded-full px-5 py-2 text-sm font-semibold {{ $activeCategory === 'office' ? 'bg-[var(--phr-primary)] text-white' : 'border border-[var(--phr-border)] hover:border-[var(--phr-primary)]' }}">
                    Offices
                </a>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-7">
                @forelse($items as $item)
                    <figure class="phr-card phr-card-hover overflow-hidden">
                        <img src="{{ $item->imageUrl() }}" alt="{{ $item->title }}" loading="lazy" class="h-64 w-full object-cover">
                        <figcaption class="p-5">
                            <span class="text-xs font-bold uppercase tracking-wider text-[var(--phr-accent)]">{{ ucfirst($item->category) }}</span>
                            <h2 class="mt-1 text-lg font-bold text-[var(--phr-text)]">{{ $item->title }}</h2>
                            @if($item->caption)
                                <p class="mt-1 text-sm text-[var(--phr-text-muted)]">{{ $item->caption }}</p>
                            @endif
                        </figcaption>
                    </figure>
                @empty
                    <p class="col-span-full text-center text-[var(--phr-text-muted)]">No gallery items available in this category yet.</p>
                @endforelse
            </div>
        </div>
    </section>
</x-layouts.public>
