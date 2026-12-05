<x-layouts.admin title="Staff Dashboard">
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
        <div class="phr-card p-6 border-l-4 border-l-[var(--phr-primary)]">
            <p class="text-xs font-semibold uppercase text-[var(--phr-text-muted)]">Total Candidates</p>
            <p class="mt-2 text-3xl font-extrabold text-[var(--phr-primary)]">{{ $totalCandidates }}</p>
        </div>
        <div class="phr-card p-6 border-l-4 border-l-[var(--phr-accent)]">
            <p class="text-xs font-semibold uppercase text-[var(--phr-text-muted)]">Pending Review</p>
            <p class="mt-2 text-3xl font-extrabold text-[var(--phr-accent)]">{{ $pendingReview }}</p>
        </div>
        <div class="phr-card p-6 flex flex-col justify-between">
            <p class="text-xs font-semibold uppercase text-[var(--phr-text-muted)]">Candidate Operations</p>
            <a href="{{ route('admin.candidates.index') }}" class="phr-btn-primary text-sm mt-3">Manage Candidates</a>
        </div>
    </div>

    <div class="space-y-8">
        <div class="phr-card p-6 overflow-x-auto">
            <h2 class="text-lg font-extrabold text-[var(--phr-primary)] mb-4">Recent Candidates</h2>
            <table class="w-full text-left text-sm">
                <thead>
                    <tr class="border-b border-[var(--phr-border)] text-[var(--phr-text-muted)]">
                        <th class="py-2 pr-4">Name</th>
                        <th class="py-2 pr-4">Passport</th>
                        <th class="py-2 pr-4">Job</th>
                        <th class="py-2 pr-4">Country</th>
                        <th class="py-2 pr-4">Agent</th>
                        <th class="py-2">Stage</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($recentCandidates as $c)
                        <tr class="border-b border-[var(--phr-border)]/60">
                            <td class="py-3 pr-4 font-semibold">{{ $c->full_name }}</td>
                            <td class="py-3 pr-4">{{ $c->passport_no }}</td>
                            <td class="py-3 pr-4">{{ $c->job_title }}</td>
                            <td class="py-3 pr-4">{{ $c->country }}</td>
                            <td class="py-3 pr-4">{{ $c->agent?->name ?? '-' }}</td>
                            <td class="py-3"><span class="rounded-full bg-[var(--phr-primary-soft)] px-2.5 py-0.5 text-xs font-bold text-[var(--phr-primary)]">{{ $c->stage }}</span></td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="py-4 text-center text-[var(--phr-text-muted)]">No recent candidates.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="phr-card p-6 overflow-x-auto">
            <h2 class="text-lg font-extrabold text-[var(--phr-primary)] mb-4">Shram Ready Candidates</h2>
            <table class="w-full text-left text-sm">
                <thead>
                    <tr class="border-b border-[var(--phr-border)] text-[var(--phr-text-muted)]">
                        <th class="py-2 pr-4">Name</th>
                        <th class="py-2 pr-4">Passport</th>
                        <th class="py-2 pr-4">Country</th>
                        <th class="py-2">Agent</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($shramReady as $c)
                        <tr class="border-b border-[var(--phr-border)]/60">
                            <td class="py-3 pr-4 font-semibold">{{ $c->full_name }}</td>
                            <td class="py-3 pr-4">{{ $c->passport_no }}</td>
                            <td class="py-3 pr-4">{{ $c->country }}</td>
                            <td class="py-3">{{ $c->agent?->name ?? '-' }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="py-4 text-center text-[var(--phr-text-muted)]">No Shram Ready candidates.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-layouts.admin>
