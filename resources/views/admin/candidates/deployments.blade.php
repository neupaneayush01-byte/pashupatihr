<x-layouts.admin title="Deployment & Clearance Records">
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-6">
        <div class="phr-card p-5 border-l-4 border-l-emerald-500">
            <p class="text-xs font-semibold uppercase text-[var(--phr-text-muted)]">Total Deployed</p>
            <p class="mt-1.5 text-2xl font-extrabold text-emerald-600">{{ $summary['deployed'] }}</p>
        </div>
        <div class="phr-card p-5 border-l-4 border-l-sky-500">
            <p class="text-xs font-semibold uppercase text-[var(--phr-text-muted)]">Ticketed (Ready for Flight)</p>
            <p class="mt-1.5 text-2xl font-extrabold text-sky-600">{{ $summary['ticketed'] }}</p>
        </div>
        <div class="phr-card p-5 border-l-4 border-l-amber-500">
            <p class="text-xs font-semibold uppercase text-[var(--phr-text-muted)]">Shram Cleared</p>
            <p class="mt-1.5 text-2xl font-extrabold text-amber-600">{{ $summary['shram_ready'] }}</p>
        </div>
    </div>

    <div class="phr-card p-4 mb-4">
        <form method="GET" action="{{ route('admin.deployments.index') }}" class="flex flex-wrap items-center gap-3">
            <input type="text" name="country" value="{{ $country }}" placeholder="Filter by destination country..."
                   class="flex-1 min-w-[200px] rounded-xl border border-[var(--phr-border-strong)] bg-[var(--phr-bg)] px-3.5 py-2 text-sm">
            <button type="submit" class="rounded-xl bg-[var(--phr-primary)] px-4 py-2 text-sm font-semibold text-white">Filter</button>
        </form>
    </div>

    <div class="phr-card p-6 overflow-x-auto">
        <table class="w-full text-left text-xs sm:text-sm">
            <thead>
                <tr class="border-b border-[var(--phr-border)] text-[var(--phr-text-muted)]">
                    <th class="py-2 pr-3">Candidate &amp; Passport</th>
                    <th class="py-2 pr-3">Destination &amp; Employer</th>
                    <th class="py-2 pr-3">Agent Partner</th>
                    <th class="py-2 pr-3">Stage</th>
                    <th class="py-2 pr-3">Shram</th>
                    <th class="py-2 pr-3">Visa / Deploy Date</th>
                    <th class="py-2 text-right">Dossier Bundle</th>
                </tr>
            </thead>
            <tbody>
                @forelse($deployed as $item)
                    <tr class="border-b border-[var(--phr-border)]/60">
                        <td class="py-3 pr-3">
                            <p class="font-bold">{{ $item->full_name }}</p>
                            <p class="text-xs text-[var(--phr-muted)]">PP: {{ $item->passport_no }}</p>
                        </td>
                        <td class="py-3 pr-3">
                            <p class="font-semibold">{{ $item->country ?: '-' }}</p>
                            <p class="text-xs text-[var(--phr-muted)]">{{ $item->job_title }} {{ $item->company_name ? '· '.$item->company_name : '' }}</p>
                        </td>
                        <td class="py-3 pr-3">{{ $item->agent?->name ?? '-' }}</td>
                        <td class="py-3 pr-3">
                            <span class="rounded-full bg-emerald-100 px-2.5 py-0.5 text-xs font-bold text-emerald-800">{{ $item->stage }}</span>
                        </td>
                        <td class="py-3 pr-3">
                            <span class="rounded-full px-2.5 py-0.5 text-xs font-bold {{ $item->shram_ready === 'Yes' ? 'bg-emerald-100 text-emerald-800' : 'bg-amber-100 text-amber-800' }}">
                                {{ $item->shram_ready === 'Yes' ? 'Cleared' : 'Pending' }}
                            </span>
                        </td>
                        <td class="py-3 pr-3 text-xs text-[var(--phr-muted)]">
                            <div>Visa: {{ $item->visa_date?->format('Y-m-d') ?? '-' }}</div>
                            <div>Deploy: {{ $item->deployment_date?->format('Y-m-d') ?? '-' }}</div>
                        </td>
                        <td class="py-3 text-right whitespace-nowrap space-x-2">
                            <a href="{{ route('admin.candidates.clearance-bundle', $item) }}" target="_blank"
                               class="inline-flex items-center gap-1 rounded-lg bg-[var(--phr-accent)] px-3 py-1.5 text-xs font-bold text-white hover:brightness-95">
                                Dossier PDF
                            </a>
                            <a href="{{ route('admin.candidates.edit', $item) }}" class="text-xs font-semibold text-[var(--phr-secondary)] hover:underline">Edit</a>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="py-8 text-center text-[var(--phr-muted)]">No deployment records found yet.</td></tr>
                @endforelse
            </tbody>
        </table>
        <div class="mt-4">{{ $deployed->links() }}</div>
    </div>
</x-layouts.admin>
