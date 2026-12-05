<x-layouts.public
    title="Management Team | Pashupati HR Solution Pvt. Ltd."
    description="Meet the executive board and management portfolio of Pashupati HR Solution Pvt. Ltd. in Kathmandu and Saudi Arabia."
    :schemas="$schemas">

    <x-public.page-hero
        title="Leadership & Management Team"
        subtitle="Experienced directors, documentation specialists, finance leaders, and HR managers driving ethical recruitment."
        badge="Team Portfolio"
        image="images/g1.webp"
        :breadcrumbs="[['name' => 'Management Team']]" />

    <section class="py-20 reveal-on-scroll">
        <div class="phr-container space-y-14">
            <div>
                <h2 class="text-2xl font-extrabold text-[var(--phr-primary)] mb-6">Board of Directors</h2>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-7">
                    @foreach($boardMembers as $member)
                        <article class="phr-card phr-card-hover overflow-hidden">
                            @if($member->photoUrl())
                                <img src="{{ $member->photoUrl() }}" alt="{{ $member->name }}" loading="lazy" class="h-72 w-full object-cover object-top">
                            @endif
                            <div class="p-6">
                                <h3 class="text-lg font-bold text-[var(--phr-text)]">{{ $member->name }}</h3>
                                <p class="text-sm font-semibold text-[var(--phr-primary)]">{{ $member->designation }}</p>
                                @if($member->location)
                                    <p class="mt-1 text-xs text-[var(--phr-text-muted)]">{{ $member->location }}</p>
                                @endif
                                @if($member->bio)
                                    <p class="mt-3 text-sm text-[var(--phr-text-secondary)]">{{ $member->bio }}</p>
                                @endif
                            </div>
                        </article>
                    @endforeach
                </div>
            </div>

            @if($managementMembers->isNotEmpty())
                <div>
                    <h2 class="text-2xl font-extrabold text-[var(--phr-secondary)] mb-6">Departmental Management</h2>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-7">
                        @foreach($managementMembers as $member)
                            <article class="phr-card phr-card-hover overflow-hidden">
                                @if($member->photoUrl())
                                    <img src="{{ $member->photoUrl() }}" alt="{{ $member->name }}" loading="lazy" class="h-64 w-full object-cover object-top">
                                @else
                                    <div class="h-64 w-full bg-gradient-to-br from-[#0B5F16] to-[#0D47A1] flex items-center justify-center text-white text-5xl font-extrabold">
                                        {{ strtoupper(substr($member->name, 0, 1)) }}
                                    </div>
                                @endif
                                <div class="p-6">
                                    <h3 class="text-lg font-bold text-[var(--phr-text)]">{{ $member->name }}</h3>
                                    <p class="text-sm font-semibold text-[var(--phr-primary)]">{{ $member->designation }}</p>
                                    @if($member->location)
                                        <p class="mt-1 text-xs text-[var(--phr-text-muted)]">{{ $member->location }}</p>
                                    @endif
                                    @if($member->bio)
                                        <p class="mt-3 text-sm text-[var(--phr-text-secondary)]">{{ $member->bio }}</p>
                                    @endif
                                </div>
                            </article>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>
    </section>
</x-layouts.public>
