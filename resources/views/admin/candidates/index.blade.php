<x-layouts.admin title="Candidates Sourcing Ledger">
    <!-- Top Header & CTA -->
    <div class="flex flex-wrap items-center justify-between gap-4 mb-5">
        <p class="text-sm text-[var(--phr-muted)]">Track sourced candidates, pipeline stages, 8-document clearance dossiers, and Shram clearance PDFs.</p>
        <div class="flex flex-wrap items-center gap-2.5">
            <a href="{{ route('admin.candidates.create') }}" class="phr-btn-primary text-sm">+ Register Candidate</a>
            <a href="{{ route('admin.candidates.export') }}" class="phr-btn-accent text-sm">Export Ledger CSV</a>
        </div>
    </div>

    <!-- Filter & Search Card -->
    <div class="phr-card p-4 mb-4">
        <form method="GET" action="{{ route('admin.candidates.index') }}" class="flex flex-wrap items-center gap-3">
            <input type="text" name="q" value="{{ $q }}" placeholder="Search by name, passport, or MOFA..."
                   class="flex-1 min-w-[220px] rounded-xl border border-[var(--phr-border-strong)] bg-[var(--phr-bg)] px-3.5 py-2 text-sm">
            <select name="stage" class="rounded-xl border border-[var(--phr-border-strong)] bg-[var(--phr-bg)] px-3.5 py-2 text-sm">
                <option value="">All Pipeline Stages</option>
                @foreach(\App\Models\Candidate::STAGES as $s)
                    <option value="{{ $s }}" @selected($stage === $s)>{{ $s }}</option>
                @endforeach
            </select>
            <button type="submit" class="rounded-xl bg-[var(--phr-primary)] px-4 py-2 text-sm font-semibold text-white hover:opacity-90">Filter</button>
        </form>
    </div>

    <!-- Import Sourced Candidates (CSV) -->
    <div class="phr-card p-4 mb-4">
        <form method="POST" action="{{ route('admin.candidates.import') }}" enctype="multipart/form-data" class="flex flex-wrap items-center justify-between gap-3">
            @csrf
            <div class="flex flex-wrap items-center gap-3">
                <span class="text-xs sm:text-sm font-bold text-[var(--phr-text)]">Import Sourced Candidates:</span>
                <input type="file" name="csv_file" accept=".csv,.txt" required
                       class="rounded-xl border border-dashed border-[var(--phr-border-strong)] bg-[var(--phr-bg)] px-3 py-1.5 text-xs">
            </div>
            <button type="submit" class="rounded-xl bg-amber-500 px-4 py-2 text-xs font-bold text-slate-950 hover:bg-amber-400 transition">
                Upload &amp; Import CSV
            </button>
        </form>
        <p class="mt-2 text-[11px] text-[var(--phr-muted)]">
            CSV file columns: <span class="italic">Name, Passport, MOFA, Job, Country, Company, Agent, Stage, Shram, Visa Date, Deploy Date, Created</span>
        </p>
        @error('csv_file') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
    </div>

    <!-- Bulk Actions + Ledger Table -->
    <div class="phr-card p-6 overflow-x-auto" x-data="{ selected: [] }">
        <form method="POST" action="{{ route('admin.candidates.bulk') }}" class="mb-4 flex flex-wrap items-center gap-2 pb-4 border-b border-[var(--phr-border)]">
            @csrf
            <template x-for="id in selected" :key="id">
                <input type="hidden" name="ids[]" :value="id">
            </template>
            <span class="text-xs font-semibold text-[var(--phr-muted)] mr-1">Bulk Actions:</span>
            <select name="bulk_action" required class="rounded-lg border border-[var(--phr-border-strong)] bg-[var(--phr-bg)] px-3 py-1.5 text-xs">
                <option value="">Choose Action</option>
                <option value="stage">Update Stage</option>
                <option value="delete">Delete Selected</option>
            </select>
            <select name="bulk_stage" class="rounded-lg border border-[var(--phr-border-strong)] bg-[var(--phr-bg)] px-3 py-1.5 text-xs">
                <option value="">Select Stage</option>
                @foreach(\App\Models\Candidate::STAGES as $s)
                    <option value="{{ $s }}">{{ $s }}</option>
                @endforeach
            </select>
            <button type="submit" class="rounded-lg bg-[var(--phr-primary)] px-3.5 py-1.5 text-xs font-semibold text-white">Apply Action</button>
        </form>

        <table class="w-full text-left text-xs sm:text-sm">
            <thead>
                <tr class="border-b border-[var(--phr-border)] text-[var(--phr-text-muted)]">
                    <th class="py-2 pr-3"><input type="checkbox" @change="selected = $event.target.checked ? @json($candidates->pluck('id')) : []"></th>
                    <th class="py-2 pr-3">Photo</th>
                    <th class="py-2 pr-3">Name &amp; Passport</th>
                    <th class="py-2 pr-3">MOFA</th>
                    <th class="py-2 pr-3">Job &amp; Country</th>
                    <th class="py-2 pr-3">Agent</th>
                    <th class="py-2 pr-3">Stage</th>
                    <th class="py-2 pr-3">Shram &amp; Dossier</th>
                    <th class="py-2 text-right">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($candidates as $c)
                    <tr class="border-b border-[var(--phr-border)]/60">
                        <td class="py-3 pr-3"><input type="checkbox" value="{{ $c->id }}" x-model="selected"></td>
                        <td class="py-3 pr-3">
                            @if($c->photoUrl())
                                <img src="{{ $c->photoUrl() }}" alt="{{ $c->full_name }}" class="h-10 w-10 rounded-lg object-cover">
                            @else
                                <div class="flex h-10 w-10 items-center justify-center rounded-lg bg-[var(--phr-bg-alt)] font-bold">{{ strtoupper(substr($c->full_name, 0, 1)) }}</div>
                            @endif
                        </td>
                        <td class="py-3 pr-3">
                            <div class="font-bold">{{ $c->full_name }}</div>
                            <div class="text-xs text-[var(--phr-text-muted)]">PP: {{ $c->passport_no }}</div>
                        </td>
                        <td class="py-3 pr-3">{{ $c->mofa_no ?: '-' }}</td>
                        <td class="py-3 pr-3">
                            <div>{{ $c->job_title ?: '-' }}</div>
                            <div class="text-xs text-[var(--phr-text-muted)]">{{ $c->country }} {{ $c->company_name ? '('.$c->company_name.')' : '' }}</div>
                        </td>
                        <td class="py-3 pr-3">{{ $c->agent?->name ?? '-' }}</td>
                        <td class="py-3 pr-3">
                            <form method="POST" action="{{ route('admin.candidates.stage', $c) }}" class="flex items-center gap-1.5">
                                @csrf
                                @method('PATCH')
                                <select name="stage" class="rounded-lg border border-[var(--phr-border-strong)] bg-[var(--phr-bg)] px-2 py-1 text-xs">
                                    @foreach(\App\Models\Candidate::STAGES as $s)
                                        <option value="{{ $s }}" @selected($c->stage === $s)>{{ $s }}</option>
                                    @endforeach
                                </select>
                                <button type="submit" class="rounded-lg bg-[var(--phr-primary)] px-2.5 py-1 text-xs font-semibold text-white">Save</button>
                            </form>
                        </td>
                        <td class="py-3 pr-3">
                            <span class="rounded-full px-2.5 py-0.5 text-xs font-bold {{ $c->shram_ready === 'Yes' ? 'bg-emerald-100 text-emerald-800' : 'bg-red-100 text-red-800' }}">
                                {{ $c->shram_ready === 'Yes' ? 'Cleared' : 'Pending' }}
                            </span>
                        </td>
                        <td class="py-3 text-right whitespace-nowrap">
                            <div class="inline-flex items-center justify-end gap-2">
                                <a href="{{ route('admin.candidates.edit', $c) }}" class="rounded-lg border border-[var(--phr-border)] px-2.5 py-1 text-xs font-semibold text-[var(--phr-secondary)] hover:bg-[var(--phr-bg)]">Edit</a>
                                <form method="POST" action="{{ route('admin.candidates.destroy', $c) }}" class="inline" onsubmit="return confirm('Permanently delete this candidate and all dossier files?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-xs font-semibold text-red-600 hover:underline">Delete</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="9" class="py-8 text-center text-[var(--phr-text-muted)]">No candidates found matching your filter.</td></tr>
                @endforelse
            </tbody>
        </table>

        <div class="mt-4">{{ $candidates->links() }}</div>
    </div>
</x-layouts.admin>
