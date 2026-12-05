<x-layouts.admin title="Agent Dashboard">
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
        <div class="phr-card p-6 border-l-4 border-l-[var(--phr-primary)]">
            <p class="text-xs font-semibold uppercase text-[var(--phr-text-muted)]">My Assigned Candidates</p>
            <p class="mt-2 text-3xl font-extrabold text-[var(--phr-primary)]">{{ $totalCount }}</p>
        </div>
        <div class="phr-card p-6 border-l-4 border-l-[var(--phr-emerald)]">
            <p class="text-xs font-semibold uppercase text-[var(--phr-text-muted)]">Deployed Candidates</p>
            <p class="mt-2 text-3xl font-extrabold text-emerald-600">{{ $deployedCount }}</p>
        </div>
    </div>

    <div class="phr-card p-6 overflow-x-auto">
        <h2 class="text-lg font-extrabold text-[var(--phr-primary)] mb-4">My Candidates</h2>
        <table class="w-full text-left text-sm">
            <thead>
                <tr class="border-b border-[var(--phr-border)] text-[var(--phr-text-muted)]">
                    <th class="py-2 pr-4">Photo</th>
                    <th class="py-2 pr-4">Name</th>
                    <th class="py-2 pr-4">Passport</th>
                    <th class="py-2 pr-4">Job Title</th>
                    <th class="py-2 pr-4">Country</th>
                    <th class="py-2 pr-4">Company</th>
                    <th class="py-2 pr-4">Stage</th>
                    <th class="py-2">Added On</th>
                </tr>
            </thead>
            <tbody>
                @forelse($candidates as $c)
                    <tr class="border-b border-[var(--phr-border)]/60">
                        <td class="py-3 pr-4">
                            @if($c->photoUrl())
                                <img src="{{ $c->photoUrl() }}" alt="{{ $c->full_name }}" class="h-10 w-10 rounded-lg object-cover border border-[var(--phr-primary)]">
                            @else
                                <div class="flex h-10 w-10 items-center justify-center rounded-lg bg-[var(--phr-bg-alt)] text-xs font-bold">N/A</div>
                            @endif
                        </td>
                        <td class="py-3 pr-4 font-semibold">{{ $c->full_name }}</td>
                        <td class="py-3 pr-4">{{ $c->passport_no }}</td>
                        <td class="py-3 pr-4">{{ $c->job_title }}</td>
                        <td class="py-3 pr-4">{{ $c->country }}</td>
                        <td class="py-3 pr-4">{{ $c->company_name }}</td>
                        <td class="py-3 pr-4"><span class="rounded-full bg-[var(--phr-primary-soft)] px-2.5 py-0.5 text-xs font-bold text-[var(--phr-primary)]">{{ $c->stage }}</span></td>
                        <td class="py-3">{{ $c->created_at?->format('d M Y') }}</td>
                    </tr>
                @empty
                    <tr><td colspan="8" class="py-6 text-center text-[var(--phr-text-muted)]">No candidates assigned to you yet.</td></tr>
                @endforelse
            </tbody>
        </table>
        <div class="mt-4">{{ $candidates->links() }}</div>
    </div>
</x-layouts.admin>
