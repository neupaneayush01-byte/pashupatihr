<x-layouts.public
    title="Overseas Job Vacancies | Pashupati HR Solution Pvt. Ltd."
    description="Explore current overseas job vacancies and demand openings offered by Pashupati HR Solution Pvt. Ltd."
    :schemas="$schemas">

    <x-public.page-hero
        title="Overseas Job Vacancies"
        subtitle="Verified international employment openings managed ethically under Government of Nepal License No. 1400/074/075."
        badge="Current Openings"
        image="images/world.webp"
        :breadcrumbs="[['name' => 'Job Vacancies']]" />

    <section class="py-16 reveal-on-scroll">
        <div class="phr-container">
            <form method="GET" action="{{ route('vacancies.index') }}" class="phr-card p-5 mb-10 grid grid-cols-1 md:grid-cols-4 gap-4">
                <input type="text" name="q" value="{{ $search }}" placeholder="Search job title, category, or employer..."
                       class="md:col-span-2 rounded-xl border border-[var(--phr-border-strong)] bg-[var(--phr-bg)] px-4 py-2.5 text-sm">
                <select name="country" class="rounded-xl border border-[var(--phr-border-strong)] bg-[var(--phr-bg)] px-4 py-2.5 text-sm">
                    <option value="">All Countries</option>
                    @foreach($countries as $country)
                        <option value="{{ $country }}" @selected($activeCountry === $country)>{{ $country }}</option>
                    @endforeach
                </select>
                <button type="submit" class="phr-btn-primary text-sm">Filter Openings</button>
            </form>

            @if($vacancies->isNotEmpty())
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-7">
                    @foreach($vacancies as $vacancy)
                        <article class="phr-card phr-card-hover overflow-hidden flex flex-col">
                            @if($vacancy->imageUrl())
                                <a href="{{ route('vacancies.show', $vacancy->slug) }}" class="block bg-slate-100 dark:bg-slate-900 border-b border-[var(--phr-border)]">
                                    <img src="{{ $vacancy->imageUrl() }}" alt="{{ $vacancy->title }}" loading="lazy" class="w-full h-56 object-contain mx-auto">
                                </a>
                            @endif
                            <div class="p-6 flex-1 flex flex-col">
                                <div class="flex items-center justify-between gap-2 mb-3">
                                    <span class="rounded-full bg-[var(--phr-primary-soft)] px-3 py-1 text-xs font-bold text-[var(--phr-primary)]">{{ $vacancy->country }}</span>
                                    <span class="text-xs font-semibold text-[var(--phr-text-muted)]">{{ $vacancy->positions_count }} Positions</span>
                                </div>
                                <h2 class="text-xl font-bold text-[var(--phr-text)]">{{ $vacancy->title }}</h2>
                                @if($vacancy->company_name)
                                    <p class="mt-1 text-xs font-medium text-[var(--phr-text-muted)]">{{ $vacancy->company_name }}</p>
                                @endif
                                @if($vacancy->salary)
                                    <p class="mt-3 text-sm font-bold text-[var(--phr-secondary)]">{{ $vacancy->currency }} {{ $vacancy->salary }}</p>
                                @endif
                                <p class="mt-3 text-sm text-[var(--phr-text-muted)] line-clamp-3 flex-1">{{ strip_tags($vacancy->description) }}</p>
                                <a href="{{ route('vacancies.show', $vacancy->slug) }}" class="mt-5 phr-btn-primary text-xs py-2.5">
                                    View Position Details
                                </a>
                            </div>
                        </article>
                    @endforeach
                </div>

                <div class="mt-10">
                    {{ $vacancies->links() }}
                </div>
            @else
                <div class="phr-card p-10 text-center max-w-2xl mx-auto space-y-4">
                    <h2 class="text-2xl font-extrabold text-[var(--phr-text)]">No Public Online Listings Currently Active</h2>
                    <p class="text-sm leading-relaxed text-[var(--phr-text-muted)]">
                        Active overseas demand letters are also coordinated directly at our Kathmandu Head Office and Itahari Branch Office. Please review our official demand templates or contact our recruitment team to inquire about upcoming interviews.
                    </p>
                    <div class="pt-2 flex flex-wrap justify-center gap-3">
                        <a href="{{ route('documents') }}" class="phr-btn-primary text-sm">View Demand Letters</a>
                        <a href="{{ route('contact') }}" class="phr-btn-accent text-sm">Contact Recruitment Desk</a>
                    </div>
                </div>
            @endif
        </div>
    </section>
</x-layouts.public>
