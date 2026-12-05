<x-layouts.admin title="Live Office Rent Ledger">
    <!-- Live Totals Summary -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-6">
        <div class="phr-card p-5 border-l-4 border-l-slate-400">
            <p class="text-xs font-semibold uppercase text-[var(--phr-text-muted)]">Total Billed Rent</p>
            <p class="mt-1.5 text-2xl font-extrabold text-[var(--phr-text)]">NPR {{ number_format($totalBilled, 2) }}</p>
        </div>
        <div class="phr-card p-5 border-l-4 border-l-emerald-500">
            <p class="text-xs font-semibold uppercase text-[var(--phr-text-muted)]">Total Rent Paid</p>
            <p class="mt-1.5 text-2xl font-extrabold text-emerald-600">NPR {{ number_format($totalPaid, 2) }}</p>
        </div>
        <div class="phr-card p-5 border-l-4 border-l-red-500">
            <p class="text-xs font-semibold uppercase text-[var(--phr-text-muted)]">Remaining Unpaid Rent</p>
            <p class="mt-1.5 text-2xl font-extrabold text-red-600">NPR {{ number_format($totalPending, 2) }}</p>
        </div>
    </div>

    <div class="phr-card p-6 mb-8">
        <h2 class="text-base font-extrabold text-[var(--phr-primary)] mb-4">Add Monthly Rent Due</h2>
        <form method="POST" action="{{ route('admin.rent.store') }}" class="grid grid-cols-1 sm:grid-cols-4 gap-3">
            @csrf
            <select name="month" required class="rounded-xl border border-[var(--phr-border-strong)] bg-[var(--phr-bg)] px-3 py-2 text-sm">
                @foreach($nepaliMonths as $num => $name)
                    <option value="{{ $num }}">{{ $name }}</option>
                @endforeach
            </select>
            <select name="year" required class="rounded-xl border border-[var(--phr-border-strong)] bg-[var(--phr-bg)] px-3 py-2 text-sm">
                @for($y = now()->year; $y >= now()->year - 3; $y--)
                    <option value="{{ $y }}">{{ $y }}</option>
                @endfor
            </select>
            <input type="number" step="0.01" name="amount" placeholder="Rent Amount (NPR)" required
                   class="rounded-xl border border-[var(--phr-border-strong)] bg-[var(--phr-bg)] px-3 py-2 text-sm">
            <button type="submit" class="phr-btn-primary text-sm">Add Rent</button>
        </form>
    </div>

    <div class="phr-card p-6" x-data="{ tab: 'pending', editingId: null }">
        <div class="flex flex-wrap gap-2 mb-5">
            <button type="button" @click="tab = 'pending'" :class="tab === 'pending' ? 'bg-[var(--phr-primary)] text-white' : 'bg-[var(--phr-bg-alt)]'" class="rounded-xl px-4 py-2 text-sm font-semibold">Pending / Partial ({{ $pendingRents->count() }})</button>
            <button type="button" @click="tab = 'paid'" :class="tab === 'paid' ? 'bg-[var(--phr-primary)] text-white' : 'bg-[var(--phr-bg-alt)]'" class="rounded-xl px-4 py-2 text-sm font-semibold">Paid History ({{ $paidRents->count() }})</button>
        </div>

        <div x-show="tab === 'pending'" class="overflow-x-auto">
            <table class="w-full text-left text-xs sm:text-sm">
                <thead>
                    <tr class="border-b border-[var(--phr-border)] text-[var(--phr-text-muted)]">
                        <th class="py-2 pr-3">Month / Year</th>
                        <th class="py-2 pr-3">Due / Paid / Remaining</th>
                        <th class="py-2 pr-3">Record Payment (Full, Half, or Custom)</th>
                        <th class="py-2 text-right">Edit / Delete</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($pendingRents as $r)
                        @php($rem = $r->remainingAmount())
                        <tr class="border-b border-[var(--phr-border)]/60 align-top">
                            <td class="py-3 pr-3 font-semibold">
                                {{ $r->monthName() }} {{ $r->rent_year }}
                                @if($r->status === 'partial')
                                    <span class="ml-1 rounded-full bg-amber-100 px-2 py-0.5 text-[10px] font-bold text-amber-800">Partial</span>
                                @endif
                            </td>
                            <td class="py-3 pr-3 text-xs space-y-0.5">
                                <div>Total: <strong>NPR {{ number_format($r->due_amount, 2) }}</strong></div>
                                <div class="text-emerald-600">Paid: NPR {{ number_format($r->paid_amount ?? 0, 2) }}</div>
                                <div class="text-red-600 font-bold">Left: NPR {{ number_format($rem, 2) }}</div>
                            </td>
                            <td class="py-3 pr-3">
                                <div class="flex flex-wrap items-center gap-2">
                                    <form method="POST" action="{{ route('admin.rent.paid', $r) }}" class="flex items-center gap-2">
                                        @csrf @method('PATCH')
                                        <input type="number" step="0.01" max="{{ $rem }}" min="1" name="amount" value="{{ $rem }}" required
                                               class="w-28 rounded-lg border border-[var(--phr-border-strong)] bg-[var(--phr-bg)] px-2.5 py-1.5 text-xs">
                                        <button type="submit" class="rounded-lg bg-[var(--phr-primary)] px-3 py-1.5 text-xs font-semibold text-white">Pay</button>
                                    </form>
                                    <form method="POST" action="{{ route('admin.rent.paid', $r) }}">
                                        @csrf @method('PATCH')
                                        <input type="hidden" name="pay_mode" value="half">
                                        <button type="submit" class="rounded-lg bg-amber-500 px-3 py-1.5 text-xs font-bold text-slate-950 hover:bg-amber-400">
                                            Pay Half (50%)
                                        </button>
                                    </form>
                                </div>

                                <div x-show="editingId === {{ $r->id }}" x-cloak class="mt-3 rounded-xl border border-[var(--phr-border)] bg-[var(--phr-bg)] p-3">
                                    <form method="POST" action="{{ route('admin.rent.update', $r) }}" class="flex flex-wrap items-center gap-2">
                                        @csrf @method('PUT')
                                        <select name="rent_month" class="rounded-lg border border-[var(--phr-border-strong)] bg-[var(--phr-surface)] px-2 py-1 text-xs">
                                            @foreach($nepaliMonths as $mNum => $mName)
                                                <option value="{{ $mNum }}" @selected($r->rent_month == $mNum)>{{ $mName }}</option>
                                            @endforeach
                                        </select>
                                        <input type="number" name="rent_year" value="{{ $r->rent_year }}" class="w-20 rounded-lg border border-[var(--phr-border-strong)] bg-[var(--phr-surface)] px-2 py-1 text-xs">
                                        <input type="number" step="0.01" name="due_amount" value="{{ $r->due_amount }}" class="w-28 rounded-lg border border-[var(--phr-border-strong)] bg-[var(--phr-surface)] px-2 py-1 text-xs">
                                        <button type="submit" class="rounded-lg bg-[var(--phr-secondary)] px-3 py-1 text-xs font-semibold text-white">Save Edit</button>
                                    </form>
                                </div>
                            </td>
                            <td class="py-3 text-right space-x-2 whitespace-nowrap">
                                <button type="button" @click="editingId = editingId === {{ $r->id }} ? null : {{ $r->id }}" class="font-semibold text-[var(--phr-secondary)] hover:underline">
                                    Edit
                                </button>
                                <form method="POST" action="{{ route('admin.rent.destroy', $r) }}" class="inline" onsubmit="return confirm('Permanently delete this office rent record from database?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="font-semibold text-red-600 hover:underline">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="py-6 text-center text-[var(--phr-text-muted)]">No pending or partial rent dues.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div x-show="tab === 'paid'" x-cloak class="overflow-x-auto">
            <table class="w-full text-left text-xs sm:text-sm">
                <thead>
                    <tr class="border-b border-[var(--phr-border)] text-[var(--phr-text-muted)]">
                        <th class="py-2 pr-4">Month / Year</th>
                        <th class="py-2 pr-4">Paid Amount</th>
                        <th class="py-2 pr-4">Total Due</th>
                        <th class="py-2 pr-4">Status</th>
                        <th class="py-2 pr-4">Payment Date</th>
                        <th class="py-2 text-right">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($paidRents as $p)
                        @php($actualPaid = $p->status === 'paid' ? (float) $p->due_amount : (float) ($p->paid_amount ?? 0))
                        <tr class="border-b border-[var(--phr-border)]/60">
                            <td class="py-3 pr-4 font-semibold">{{ $p->monthName() }} {{ $p->rent_year }}</td>
                            <td class="py-3 pr-4 text-emerald-600 font-bold">NPR {{ number_format($actualPaid, 2) }}</td>
                            <td class="py-3 pr-4 text-xs text-[var(--phr-text-muted)]">NPR {{ number_format($p->due_amount, 2) }}</td>
                            <td class="py-3 pr-4">
                                <span class="rounded-full px-2.5 py-0.5 text-[11px] font-bold {{ $p->status === 'paid' ? 'bg-emerald-100 text-emerald-800' : 'bg-amber-100 text-amber-800' }}">
                                    {{ $p->status === 'paid' ? 'Paid in Full' : 'Partial (Left: NPR '.number_format($p->remainingAmount(), 2).')' }}
                                </span>
                            </td>
                            <td class="py-3 pr-4 text-xs text-[var(--phr-text-muted)]">{{ $p->paid_at?->format('d M Y, h:i A') ?? $p->updated_at?->format('d M Y') }}</td>
                            <td class="py-3 text-right">
                                <form method="POST" action="{{ route('admin.rent.destroy', $p) }}" class="inline" onsubmit="return confirm('Permanently delete this rent payment record?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="font-semibold text-red-600 hover:underline">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="py-6 text-center text-[var(--phr-text-muted)]">No rent payment history recorded yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-layouts.admin>
