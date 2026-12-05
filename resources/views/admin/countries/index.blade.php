<x-layouts.admin title="Destination Countries & Flags">
    <div class="flex flex-wrap items-center justify-between gap-4 mb-6">
        <p class="text-sm text-[var(--phr-muted)]">Manage overseas deployment countries, ISO flag codes, and featured industry sectors.</p>
        <a href="{{ route('admin.countries.create') }}" class="phr-btn-primary text-sm">+ Add Destination Country</a>
    </div>

    <div class="phr-card p-6 overflow-x-auto">
        <table class="w-full text-left text-xs sm:text-sm">
            <thead>
                <tr class="border-b border-[var(--phr-border)] text-[var(--phr-text-muted)]">
                    <th class="py-2 pr-3">Flag</th>
                    <th class="py-2 pr-3">Country</th>
                    <th class="py-2 pr-3">ISO</th>
                    <th class="py-2 pr-3">Key Sectors</th>
                    <th class="py-2 pr-3">Order</th>
                    <th class="py-2 pr-3">Status</th>
                    <th class="py-2 text-right">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($countries as $country)
                    <tr class="border-b border-[var(--phr-border)]/60">
                        <td class="py-3 pr-3">
                            <x-public.country-flag :code="$country->iso_code" :name="$country->name" class="h-6 w-9 rounded border border-slate-200 shadow-xs" />
                        </td>
                        <td class="py-3 pr-3 font-bold">{{ $country->name }}</td>
                        <td class="py-3 pr-3 uppercase font-mono text-xs">{{ $country->iso_code }}</td>
                        <td class="py-3 pr-3 text-xs text-[var(--phr-muted)] max-w-xs truncate">{{ $country->key_sectors ?: '-' }}</td>
                        <td class="py-3 pr-3">{{ $country->sort_order }}</td>
                        <td class="py-3 pr-3">
                            <span class="rounded-full px-2.5 py-0.5 text-xs font-semibold {{ $country->is_published ? 'bg-emerald-100 text-emerald-800' : 'bg-slate-200 text-slate-700' }}">
                                {{ $country->is_published ? 'Published' : 'Hidden' }}
                            </span>
                        </td>
                        <td class="py-3 text-right space-x-2">
                            <a href="{{ route('admin.countries.edit', $country) }}" class="font-semibold text-[var(--phr-secondary)] hover:underline">Edit</a>
                            <form method="POST" action="{{ route('admin.countries.destroy', $country) }}" class="inline" onsubmit="return confirm('Delete this country?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="font-semibold text-red-600 hover:underline">Delete</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="py-8 text-center text-[var(--phr-muted)]">No destination countries added yet.</td></tr>
                @endforelse
            </tbody>
        </table>
        <div class="mt-4">{{ $countries->links() }}</div>
    </div>
</x-layouts.admin>
