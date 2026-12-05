<x-layouts.admin title="Candidate Flight Docs">
    <div class="phr-card p-5 mb-6 flex flex-wrap items-center justify-between gap-4">
        <div>
            <h2 class="text-base font-extrabold text-[var(--phr-primary)]">Candidate Flight &amp; Clearance Dossier Hub</h2>
            <p class="text-xs text-[var(--phr-text-muted)]">Select a candidate to upload their Airline Ticket, Shram, Visa, Contracts, SSF, Majurinama, and generate PDFs.</p>
        </div>

        <form method="GET" action="{{ route('admin.flight-docs.index') }}" class="flex items-center gap-2">
            <input type="text" name="q" value="{{ $q }}" placeholder="Search name, passport, country..."
                   class="rounded-xl border border-[var(--phr-border-strong)] bg-[var(--phr-bg)] px-3.5 py-2 text-sm">
            <button type="submit" class="rounded-xl bg-[var(--phr-primary)] px-4 py-2 text-sm font-semibold text-white">Find</button>
        </form>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
        @forelse($candidates as $c)
            @php
                $uploadedCount = collect(array_keys(\App\Models\Candidate::DOSSIER_TYPES))
                    ->filter(fn (string $slot): bool => $c->hasDossierFile($slot))
                    ->count();
            @endphp
            <div class="phr-card p-5 flex flex-col justify-between gap-4">
                <div class="flex items-center gap-3.5">
                    @if($c->photoUrl())
                        <img src="{{ $c->photoUrl() }}" alt="{{ $c->full_name }}" class="h-14 w-14 rounded-xl object-cover border border-emerald-500/40 shrink-0">
                    @else
                        <div class="flex h-14 w-14 items-center justify-center rounded-xl bg-[var(--phr-primary-soft)] font-extrabold text-[var(--phr-primary)] shrink-0">
                            {{ strtoupper(substr($c->full_name, 0, 1)) }}
                        </div>
                    @endif
                    <div class="min-w-0">
                        <p class="font-bold text-sm truncate">{{ $c->full_name }}</p>
                        <p class="text-xs text-[var(--phr-text-muted)]">PP: {{ $c->passport_no }} &bull; {{ $c->country ?: '-' }}</p>
                        <div class="mt-1 flex flex-wrap gap-1.5">
                            <span class="rounded-full bg-emerald-500/15 px-2.5 py-0.5 text-[10px] font-bold text-emerald-700 dark:text-emerald-300">
                                {{ $uploadedCount }} / 8 Docs Cleared
                            </span>
                            <span class="rounded-full px-2.5 py-0.5 text-[10px] font-bold {{ $c->shram_ready === 'Yes' ? 'bg-sky-500/15 text-sky-700 dark:text-sky-300' : 'bg-amber-500/15 text-amber-700 dark:text-amber-300' }}">
                                Shram: {{ $c->shram_ready }}
                            </span>
                        </div>
                    </div>
                </div>

                <div class="flex flex-wrap items-center gap-2 border-t border-[var(--phr-border)] pt-3">
                    <a href="{{ route('admin.flight-docs.show', $c) }}" class="flex-1 rounded-xl bg-[var(--phr-primary)] py-2 text-center text-xs font-bold text-white hover:opacity-90">
                        Upload / Manage Docs
                    </a>
                    <a href="{{ route('admin.candidates.clearance-bundle', $c) }}" target="_blank" class="rounded-xl bg-[var(--phr-accent)] px-3 py-2 text-xs font-bold text-white hover:brightness-95">
                        Open Dossier PDF
                    </a>
                </div>
            </div>
        @empty
            <div class="md:col-span-2 lg:col-span-3 phr-card p-10 text-center text-sm text-[var(--phr-text-muted)]">
                No candidates match your search. Register a candidate in <a href="{{ route('admin.candidates.create') }}" class="font-semibold text-[var(--phr-primary)] underline">Candidates Ledger</a> first.
            </div>
        @endforelse
    </div>

    <div class="mt-6">{{ $candidates->links() }}</div>
</x-layouts.admin>
