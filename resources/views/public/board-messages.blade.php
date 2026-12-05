<x-layouts.public
    title="Message from the Board | Pashupati HR Solution Pvt. Ltd."
    description="Messages from the Chairman, Vice Chairman, and Chief Administrative Officer of Pashupati HR Solution Pvt. Ltd."
    :schemas="$schemas">

    <x-public.page-hero
        title="Messages from Our Leadership Board"
        subtitle="Guided by integrity, transparency, and an unwavering commitment to Nepalese workers and global partners."
        badge="Executive Messages"
        image="images/recp.webp"
        :breadcrumbs="[['name' => 'Message from Board']]" />

    <section class="py-20 space-y-10">
        <div class="phr-container space-y-8">
            @foreach($boardMembers as $member)
                <article class="phr-card p-6 sm:p-10 grid grid-cols-1 md:grid-cols-12 gap-8 items-center reveal-on-scroll">
                    <div class="md:col-span-4">
                        @if($member->photoUrl())
                            <img src="{{ $member->photoUrl() }}" alt="{{ $member->name }}" width="400" height="420" loading="lazy"
                                 class="w-full h-72 sm:h-80 rounded-2xl object-cover object-top shadow-lg">
                        @endif
                    </div>
                    <div class="md:col-span-8 space-y-4">
                        <span class="inline-block rounded-full bg-[var(--phr-primary-soft)] px-3.5 py-1 text-xs font-bold uppercase tracking-wider text-[var(--phr-primary)]">
                            {{ $member->designation }}
                        </span>
                        <h2 class="text-2xl font-extrabold text-[var(--phr-text)]">{{ $member->name }}</h2>
                        <p class="text-base leading-relaxed text-[var(--phr-text-secondary)]">
                            {{ $member->message }}
                        </p>
                        <div class="pt-2 border-t border-[var(--phr-border)] text-sm">
                            <strong class="text-[var(--phr-text)]">{{ $member->name }}</strong>
                            <span class="text-[var(--phr-text-muted)]"> &mdash; {{ $member->designation }}, Pashupati HR Solution Pvt. Ltd.</span>
                        </div>
                    </div>
                </article>
            @endforeach
        </div>
    </section>

    @if($teamPhotos->isNotEmpty())
        <section class="py-16 bg-[var(--phr-bg-alt)] border-t border-[var(--phr-border)]">
            <div class="phr-container">
                <h2 class="text-center text-3xl font-extrabold text-[var(--phr-text)] mb-10">Our Team & Branch Network</h2>
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                    @foreach($teamPhotos as $photo)
                        <figure class="phr-card overflow-hidden">
                            <img src="{{ $photo->imageUrl() }}" alt="{{ $photo->title }}" loading="lazy" class="h-56 w-full object-cover">
                            <figcaption class="p-4 text-center font-bold text-sm text-[var(--phr-text)]">{{ $photo->title }}</figcaption>
                        </figure>
                    @endforeach
                </div>
            </div>
        </section>
    @endif
</x-layouts.public>
