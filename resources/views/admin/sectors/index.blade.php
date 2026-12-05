<x-layouts.admin title="Industry Sectors">
    <div class="flex flex-wrap items-center justify-between gap-4 mb-6">
        <p class="text-sm text-[var(--phr-muted)]">Customize industry categories and job roles shown on the Sectors page.</p>
        <a href="{{ route('admin.sectors.create') }}" class="phr-btn-primary text-sm">+ Add Sector</a>
    </div>

    <div class="phr-card p-6 overflow-x-auto">
        <table class="w-full text-left text-xs sm:text-sm">
            <thead>
                <tr class="border-b border-[var(--phr-border)] text-[var(--phr-text-muted)]">
                    <th class="py-2 pr-3">Sector Name</th>
                    <th class="py-2 pr-3">Roles</th>
                    <th class="py-2 pr-3">Order</th>
                    <th class="py-2 pr-3">Status</th>
                    <th class="py-2 text-right">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($sectors as $sector)
                    <tr class="border-b border-[var(--phr-border)]/60">
                        <td class="py-3 pr-3 font-bold">{{ $sector->name }}</td>
                        <td class="py-3 pr-3 text-xs text-[var(--phr-muted)] max-w-md truncate">{{ $sector->roles_list ?: '-' }}</td>
                        <td class="py-3 pr-3">{{ $sector->sort_order }}</td>
                        <td class="py-3 pr-3">
                            <span class="rounded-full px-2.5 py-0.5 text-xs font-semibold {{ $sector->is_published ? 'bg-emerald-100 text-emerald-800' : 'bg-slate-200 text-slate-700' }}">
                                {{ $sector->is_published ? 'Published' : 'Hidden' }}
                            </span>
                        </td>
                        <td class="py-3 text-right space-x-2">
                            <a href="{{ route('admin.sectors.edit', $sector) }}" class="font-semibold text-[var(--phr-secondary)] hover:underline">Edit</a>
                            <form method="POST" action="{{ route('admin.sectors.destroy', $sector) }}" class="inline" onsubmit="return confirm('Delete this sector?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="font-semibold text-red-600 hover:underline">Delete</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="py-8 text-center text-[var(--phr-muted)]">No sectors created yet.</td></tr>
                @endforelse
            </tbody>
        </table>
        <div class="mt-4">{{ $sectors->links() }}</div>
    </div>
</x-layouts.admin>
