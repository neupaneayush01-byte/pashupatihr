<x-layouts.public
    :title="$vacancy->title . ' — ' . $vacancy->country . ' | Pashupati HR Solution'"
    :description="Str::limit(strip_tags($vacancy->description), 155)"
    :schemas="$schemas">

    <x-public.page-hero
        :title="$vacancy->title"
        :subtitle="($vacancy->company_name ? $vacancy->company_name . ' — ' : '') . $vacancy->country"
        :badge="$vacancy->category ?: 'Overseas Placement'"
        image="images/world.webp"
        :breadcrumbs="[['name' => 'Job Vacancies', 'url' => route('vacancies.index')], ['name' => $vacancy->title]]" />

    <section class="py-16">
        <div class="phr-container grid grid-cols-1 lg:grid-cols-12 gap-10">
            <div class="lg:col-span-8 space-y-8">
                @if($vacancy->imageUrl())
                    <div class="phr-card overflow-hidden bg-slate-100 dark:bg-slate-900 p-2">
                        <img src="{{ $vacancy->imageUrl() }}" alt="{{ $vacancy->title }}" class="w-full h-auto max-h-[820px] rounded-xl object-contain mx-auto">
                    </div>
                @endif

                <div class="phr-card p-8 space-y-6">
                    <div>
                        <h2 class="text-2xl font-extrabold text-[var(--phr-primary)] mb-3">Job Description</h2>
                        <div class="prose max-w-none text-sm sm:text-base leading-relaxed text-[var(--phr-text-secondary)]">
                            {!! nl2br(e($vacancy->description)) !!}
                        </div>
                    </div>

                    @if($vacancy->requirements)
                        <div class="pt-6 border-t border-[var(--phr-border)]">
                            <h3 class="text-lg font-bold text-[var(--phr-text)] mb-2">Requirements</h3>
                            <p class="text-sm leading-relaxed text-[var(--phr-text-secondary)]">{!! nl2br(e($vacancy->requirements)) !!}</p>
                        </div>
                    @endif

                    @if($vacancy->facilities)
                        <div class="pt-6 border-t border-[var(--phr-border)]">
                            <h3 class="text-lg font-bold text-[var(--phr-text)] mb-2">Salary & Facilities</h3>
                            <p class="text-sm leading-relaxed text-[var(--phr-text-secondary)]">{!! nl2br(e($vacancy->facilities)) !!}</p>
                        </div>
                    @endif
                </div>
            </div>

            <aside class="lg:col-span-4 space-y-6">
                <div class="phr-card p-7 space-y-4">
                    <h3 class="text-lg font-extrabold text-[var(--phr-text)]">Position Summary</h3>
                    <dl class="space-y-3 text-sm">
                        <div class="flex justify-between border-b border-[var(--phr-border)] pb-2">
                            <dt class="text-[var(--phr-text-muted)]">Destination</dt>
                            <dd class="font-bold">{{ $vacancy->country }}</dd>
                        </div>
                        <div class="flex justify-between border-b border-[var(--phr-border)] pb-2">
                            <dt class="text-[var(--phr-text-muted)]">Open Positions</dt>
                            <dd class="font-bold">{{ $vacancy->positions_count }}</dd>
                        </div>
                        @if($vacancy->salary)
                            <div class="flex justify-between border-b border-[var(--phr-border)] pb-2">
                                <dt class="text-[var(--phr-text-muted)]">Salary</dt>
                                <dd class="font-bold text-[var(--phr-primary)]">{{ $vacancy->currency }} {{ $vacancy->salary }}</dd>
                            </div>
                        @endif
                        @if($vacancy->contract_period)
                            <div class="flex justify-between border-b border-[var(--phr-border)] pb-2">
                                <dt class="text-[var(--phr-text-muted)]">Contract</dt>
                                <dd class="font-bold">{{ $vacancy->contract_period }}</dd>
                            </div>
                        @endif
                        @if($vacancy->expires_at)
                            <div class="flex justify-between pb-1">
                                <dt class="text-[var(--phr-text-muted)]">Valid Through</dt>
                                <dd class="font-bold">{{ $vacancy->expires_at->format('d M Y') }}</dd>
                            </div>
                        @endif
                    </dl>
                    <a href="{{ route('contact') }}" class="phr-btn-accent w-full text-sm mt-2">Apply / Inquire Now</a>
                </div>
            </aside>
        </div>
    </section>
</x-layouts.public>
