<x-layouts.admin title="Admin Dashboard">
    <!-- Primary KPIs -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5 mb-8">
        <div class="phr-card p-5 border-l-4 border-l-[var(--phr-primary)]">
            <p class="text-xs font-semibold uppercase text-[var(--phr-text-muted)]">Total Enquiries</p>
            <div class="mt-2 flex items-baseline justify-between">
                <p class="text-3xl font-extrabold text-[var(--phr-primary)]">{{ $metrics['total_enquiries'] }}</p>
                <span class="rounded-full bg-amber-100 px-2.5 py-0.5 text-xs font-bold text-amber-800">{{ $metrics['new_enquiries'] }} new</span>
            </div>
            <a href="{{ route('admin.contacts.index') }}" class="mt-3 inline-block text-xs font-bold text-[var(--phr-secondary)] hover:underline">Manage Enquiries &rarr;</a>
        </div>

        <div class="phr-card p-5 border-l-4 border-l-[var(--phr-secondary)]">
            <p class="text-xs font-semibold uppercase text-[var(--phr-text-muted)]">Job Demands</p>
            <div class="mt-2 flex items-baseline justify-between">
                <p class="text-3xl font-extrabold text-[var(--phr-secondary)]">{{ $metrics['total_vacancies'] }}</p>
                <span class="text-xs font-semibold text-[var(--phr-text-muted)]">{{ $metrics['published_vacancies'] }} published / {{ $metrics['draft_vacancies'] }} draft</span>
            </div>
            <a href="{{ route('admin.vacancies.index') }}" class="mt-3 inline-block text-xs font-bold text-[var(--phr-secondary)] hover:underline">Manage Job Demands &rarr;</a>
        </div>

        <div class="phr-card p-5 border-l-4 border-l-[var(--phr-emerald)]">
            <p class="text-xs font-semibold uppercase text-[var(--phr-text-muted)]">Candidates</p>
            <div class="mt-2 flex items-baseline justify-between">
                <p class="text-3xl font-extrabold text-[var(--phr-primary)]">{{ $metrics['total_candidates'] }}</p>
                <span class="text-xs font-semibold text-emerald-600">{{ $metrics['deployed_candidates'] }} deployed</span>
            </div>
            <a href="{{ route('admin.candidates.index') }}" class="mt-3 inline-block text-xs font-bold text-[var(--phr-secondary)] hover:underline">Manage Candidates &rarr;</a>
        </div>

        <div class="phr-card p-5 border-l-4 border-l-[var(--phr-accent)]">
            <p class="text-xs font-semibold uppercase text-[var(--phr-text-muted)]">Live Rent &amp; Payroll</p>
            <div class="mt-2 space-y-1 text-xs sm:text-sm">
                <p class="font-bold text-[var(--phr-text)]">Rent Due: NPR {{ number_format($metrics['pending_rent'], 2) }}</p>
                <p class="text-[11px] text-emerald-600 font-semibold">Rent Paid: NPR {{ number_format($metrics['paid_rent'] ?? 0, 2) }}</p>
                <p class="font-bold text-[var(--phr-text)] pt-0.5">Payroll Due: NPR {{ number_format($metrics['pending_payroll'], 2) }}</p>
                <p class="text-[11px] text-emerald-600 font-semibold">Payroll Paid: NPR {{ number_format($metrics['paid_payroll'] ?? 0, 2) }}</p>
            </div>
            <div class="mt-2 flex gap-3 text-xs font-bold text-[var(--phr-secondary)]">
                @if(auth()->user()->hasPermission('rent'))
                    <a href="{{ route('admin.rent.index') }}" class="hover:underline">Rent</a>
                @endif
                @if(auth()->user()->hasPermission('payroll'))
                    <a href="{{ route('admin.payroll.index') }}" class="hover:underline">Payroll</a>
                @endif
            </div>
        </div>
    </div>

    <!-- Website Content Overview & Pipeline -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 mb-8">
        <div class="lg:col-span-5 phr-card p-6">
            <h2 class="text-base font-extrabold text-[var(--phr-primary)] mb-4">Website Content Overview</h2>
            <dl class="space-y-3 text-sm">
                <div class="flex justify-between border-b border-[var(--phr-border)] pb-2">
                    <dt class="text-[var(--phr-text-muted)]">CMS Pages</dt>
                    <dd class="font-bold"><a href="{{ route('admin.pages.index') }}" class="hover:underline">{{ $contentOverview['pages'] }} pages</a></dd>
                </div>
                <div class="flex justify-between border-b border-[var(--phr-border)] pb-2">
                    <dt class="text-[var(--phr-text-muted)]">Recruitment Services</dt>
                    <dd class="font-bold"><a href="{{ route('admin.services.index') }}" class="hover:underline">{{ $contentOverview['services'] }} services</a></dd>
                </div>
                <div class="flex justify-between border-b border-[var(--phr-border)] pb-2">
                    <dt class="text-[var(--phr-text-muted)]">Countries Served</dt>
                    <dd class="font-bold">{{ $contentOverview['countries'] }} destinations</dd>
                </div>
                <div class="flex justify-between border-b border-[var(--phr-border)] pb-2">
                    <dt class="text-[var(--phr-text-muted)]">Leadership & Team</dt>
                    <dd class="font-bold"><a href="{{ route('admin.leadership.index') }}" class="hover:underline">{{ $contentOverview['leadership'] }} profiles</a></dd>
                </div>
                <div class="flex justify-between">
                    <dt class="text-[var(--phr-text-muted)]">Gallery Images</dt>
                    <dd class="font-bold"><a href="{{ route('admin.gallery.index') }}" class="hover:underline">{{ $contentOverview['gallery'] }} items</a></dd>
                </div>
            </dl>
        </div>

        <div class="lg:col-span-7 phr-card p-6">
            <h2 class="text-base font-extrabold text-[var(--phr-primary)] mb-4">Candidate Pipeline Breakdown</h2>
            @php($maxPipeline = max(1, (int) (collect($pipeline)->max() ?? 1)))
            <div class="space-y-3">
                @foreach(\App\Models\Candidate::STAGES as $stage)
                    @php($count = $pipeline[$stage] ?? 0)
                    <div>
                        <div class="flex justify-between text-xs font-semibold mb-1">
                            <span>{{ $stage }}</span>
                            <span>{{ $count }}</span>
                        </div>
                        <div class="h-2.5 w-full rounded-full bg-[var(--phr-border)] overflow-hidden">
                            <div class="h-full rounded-full bg-[var(--phr-primary)]" style="width: {{ round(($count / $maxPipeline) * 100) }}%"></div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>

    <!-- Shram Ready & Ticketed Tables -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
        <div class="phr-card p-6 overflow-x-auto">
            <h2 class="text-base font-extrabold text-[var(--phr-primary)] mb-4">Shram Ready Candidates</h2>
            <table class="w-full text-left text-xs sm:text-sm">
                <thead>
                    <tr class="border-b border-[var(--phr-border)] text-[var(--phr-text-muted)]">
                        <th class="py-2 pr-3">Name</th>
                        <th class="py-2 pr-3">Passport</th>
                        <th class="py-2 pr-3">Country</th>
                        <th class="py-2">Agent</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($shramReady as $c)
                        <tr class="border-b border-[var(--phr-border)]/60">
                            <td class="py-2.5 pr-3 font-semibold">{{ $c->full_name }}</td>
                            <td class="py-2.5 pr-3">{{ $c->passport_no }}</td>
                            <td class="py-2.5 pr-3">{{ $c->country }}</td>
                            <td class="py-2.5">{{ $c->agent?->name ?? '-' }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="py-4 text-center text-[var(--phr-text-muted)]">No Shram Ready candidates.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="phr-card p-6 overflow-x-auto">
            <h2 class="text-base font-extrabold text-[var(--phr-secondary)] mb-4">Ticketed Candidates</h2>
            <table class="w-full text-left text-xs sm:text-sm">
                <thead>
                    <tr class="border-b border-[var(--phr-border)] text-[var(--phr-text-muted)]">
                        <th class="py-2 pr-3">Name</th>
                        <th class="py-2 pr-3">Passport</th>
                        <th class="py-2 pr-3">Country</th>
                        <th class="py-2">Deploy Date</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($ticketed as $c)
                        <tr class="border-b border-[var(--phr-border)]/60">
                            <td class="py-2.5 pr-3 font-semibold">{{ $c->full_name }}</td>
                            <td class="py-2.5 pr-3">{{ $c->passport_no }}</td>
                            <td class="py-2.5 pr-3">{{ $c->country }}</td>
                            <td class="py-2.5">{{ $c->deployment_date?->format('d M Y') ?? '-' }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="py-4 text-center text-[var(--phr-text-muted)]">No Ticketed candidates.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Recent Admin Activities & Enquiries -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <div class="phr-card p-6">
            <div class="flex items-center justify-between mb-4">
                <h2 class="text-base font-extrabold text-[var(--phr-primary)]">Recent Admin Activities</h2>
                <a href="{{ route('admin.activity.index') }}" class="text-xs font-bold text-[var(--phr-secondary)] hover:underline">View All</a>
            </div>
            <ul class="space-y-3 text-xs sm:text-sm">
                @forelse($recentActivities as $log)
                    <li class="flex items-start justify-between gap-3 border-b border-[var(--phr-border)]/60 pb-2.5">
                        <div>
                            <p class="font-medium">{{ $log->description }}</p>
                            <p class="text-xs text-[var(--phr-text-muted)]">{{ $log->user?->name ?? 'System' }} &bull; {{ $log->action }}</p>
                        </div>
                        <span class="shrink-0 text-xs text-[var(--phr-text-muted)]">{{ $log->created_at?->diffForHumans() }}</span>
                    </li>
                @empty
                    <li class="text-[var(--phr-text-muted)]">No logged activities yet.</li>
                @endforelse
            </ul>
        </div>

        <div class="phr-card p-6">
            <div class="flex items-center justify-between mb-4">
                <h2 class="text-base font-extrabold text-[var(--phr-primary)]">Recent Enquiries</h2>
                <a href="{{ route('admin.contacts.index') }}" class="text-xs font-bold text-[var(--phr-secondary)] hover:underline">View All</a>
            </div>
            <ul class="space-y-3 text-xs sm:text-sm">
                @forelse($recentEnquiries as $msg)
                    <li class="flex items-start justify-between gap-3 border-b border-[var(--phr-border)]/60 pb-2.5">
                        <div>
                            <p class="font-semibold">{{ $msg->name }} <span class="font-normal text-[var(--phr-text-muted)]">({{ $msg->phone }})</span></p>
                            <p class="text-xs text-[var(--phr-text-muted)] line-clamp-1">{{ $msg->subject ?: $msg->message }}</p>
                        </div>
                        <span class="rounded-full px-2.5 py-0.5 text-[11px] font-bold uppercase {{ $msg->status === 'new' ? 'bg-amber-100 text-amber-800' : 'bg-slate-100 text-slate-700' }}">
                            {{ $msg->status }}
                        </span>
                    </li>
                @empty
                    <li class="text-[var(--phr-text-muted)]">No enquiries yet.</li>
                @endforelse
            </ul>
        </div>
    </div>
</x-layouts.admin>
