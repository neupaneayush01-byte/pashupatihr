<x-layouts.admin title="Job Demands Management">
    <div class="flex flex-wrap items-center justify-between gap-4 mb-6">
        <a href="{{ route('admin.vacancies.create') }}" class="phr-btn-primary text-sm">+ Add Job Demand</a>
        <div class="flex gap-2 text-xs font-semibold">
            <a href="{{ route('admin.vacancies.index') }}" class="rounded-full px-3.5 py-1.5 {{ !$status ? 'bg-[var(--phr-primary)] text-white' : 'border border-[var(--phr-border)]' }}">All</a>
            @foreach(\App\Models\JobVacancy::STATUSES as $st)
                <a href="{{ route('admin.vacancies.index', ['status' => $st]) }}" class="rounded-full px-3.5 py-1.5 {{ $status === $st ? 'bg-[var(--phr-primary)] text-white' : 'border border-[var(--phr-border)]' }}">{{ ucfirst($st) }}</a>
            @endforeach
        </div>
    </div>

    <div class="phr-card p-6 overflow-x-auto">
        <table class="w-full text-left text-sm">
            <thead>
                <tr class="border-b border-[var(--phr-border)] text-[var(--phr-text-muted)]">
                    <th class="py-2 pr-4">Position</th>
                    <th class="py-2 pr-4">Country</th>
                    <th class="py-2 pr-4">Salary</th>
                    <th class="py-2 pr-4">Qty</th>
                    <th class="py-2 pr-4">Status</th>
                    <th class="py-2 text-right">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($vacancies as $vacancy)
                    <tr class="border-b border-[var(--phr-border)]/60">
                        <td class="py-3 pr-4">
                            <div class="font-bold">{{ $vacancy->title }}</div>
                            <div class="text-xs text-[var(--phr-text-muted)]">{{ $vacancy->company_name ?: $vacancy->category }}</div>
                        </td>
                        <td class="py-3 pr-4">{{ $vacancy->country }}</td>
                        <td class="py-3 pr-4">{{ $vacancy->salary ? $vacancy->currency.' '.$vacancy->salary : '-' }}</td>
                        <td class="py-3 pr-4">{{ $vacancy->positions_count }}</td>
                        <td class="py-3 pr-4">
                            <span class="rounded-full px-2.5 py-0.5 text-xs font-bold {{ $vacancy->status === 'published' ? 'bg-emerald-100 text-emerald-800' : 'bg-amber-100 text-amber-800' }}">
                                {{ ucfirst($vacancy->status) }}
                            </span>
                        </td>
                        <td class="py-3 text-right space-x-2 text-xs font-semibold">
                            <a href="{{ route('admin.vacancies.edit', $vacancy) }}" class="text-[var(--phr-secondary)] hover:underline">Edit</a>
                            <form method="POST" action="{{ route('admin.vacancies.toggle-publish', $vacancy) }}" class="inline">
                                @csrf @method('PATCH')
                                <button type="submit" class="text-[var(--phr-primary)] hover:underline">{{ $vacancy->status === 'published' ? 'Unpublish' : 'Publish' }}</button>
                            </form>
                            <form method="POST" action="{{ route('admin.vacancies.destroy', $vacancy) }}" class="inline" onsubmit="return confirm('Delete this job demand?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="text-red-600 hover:underline">Delete</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="py-6 text-center text-[var(--phr-text-muted)]">No job demands created yet.</td></tr>
                @endforelse
            </tbody>
        </table>
        <div class="mt-4">{{ $vacancies->links() }}</div>
    </div>
</x-layouts.admin>
