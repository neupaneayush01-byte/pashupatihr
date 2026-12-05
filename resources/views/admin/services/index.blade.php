<x-layouts.admin title="Services Management">
    <div class="mb-6">
        <a href="{{ route('admin.services.create') }}" class="phr-btn-primary text-sm">+ Add Service</a>
    </div>
    <div class="phr-card p-6 overflow-x-auto">
        <table class="w-full text-left text-sm">
            <thead>
                <tr class="border-b border-[var(--phr-border)] text-[var(--phr-text-muted)]">
                    <th class="py-2 pr-4">Order</th>
                    <th class="py-2 pr-4">Service</th>
                    <th class="py-2 pr-4">Status</th>
                    <th class="py-2 text-right">Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($services as $service)
                    <tr class="border-b border-[var(--phr-border)]/60">
                        <td class="py-3 pr-4">{{ $service->sort_order }}</td>
                        <td class="py-3 pr-4">
                            <div class="font-bold">{{ $service->title }}</div>
                            <div class="text-xs text-[var(--phr-text-muted)]">{{ Str::limit($service->short_description, 80) }}</div>
                        </td>
                        <td class="py-3 pr-4">
                            <span class="rounded-full px-2.5 py-0.5 text-xs font-bold {{ $service->is_published ? 'bg-emerald-100 text-emerald-800' : 'bg-slate-100 text-slate-700' }}">
                                {{ $service->is_published ? 'Published' : 'Hidden' }}
                            </span>
                        </td>
                        <td class="py-3 text-right space-x-2 text-xs font-semibold">
                            <a href="{{ route('admin.services.edit', $service) }}" class="text-[var(--phr-secondary)] hover:underline">Edit</a>
                            <form method="POST" action="{{ route('admin.services.destroy', $service) }}" class="inline" onsubmit="return confirm('Delete this service?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="text-red-600 hover:underline">Delete</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</x-layouts.admin>
