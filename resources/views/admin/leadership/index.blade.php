<x-layouts.admin title="Management & Leadership Team">
    <div class="mb-6">
        <a href="{{ route('admin.leadership.create') }}" class="phr-btn-primary text-sm">+ Add Team Member</a>
    </div>
    <div class="phr-card p-6 overflow-x-auto">
        <table class="w-full text-left text-sm">
            <thead>
                <tr class="border-b border-[var(--phr-border)] text-[var(--phr-text-muted)]">
                    <th class="py-2 pr-4">Member</th>
                    <th class="py-2 pr-4">Designation</th>
                    <th class="py-2 pr-4">Group</th>
                    <th class="py-2 pr-4">Location</th>
                    <th class="py-2 text-right">Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($members as $m)
                    <tr class="border-b border-[var(--phr-border)]/60">
                        <td class="py-3 pr-4 flex items-center gap-3">
                            @if($m->photoUrl())
                                <img src="{{ $m->photoUrl() }}" alt="{{ $m->name }}" class="h-10 w-10 rounded-full object-cover">
                            @else
                                <div class="flex h-10 w-10 items-center justify-center rounded-full bg-[var(--phr-primary-soft)] font-bold text-[var(--phr-primary)]">{{ strtoupper(substr($m->name, 0, 1)) }}</div>
                            @endif
                            <span class="font-bold">{{ $m->name }}</span>
                        </td>
                        <td class="py-3 pr-4">{{ $m->designation }}</td>
                        <td class="py-3 pr-4 text-xs uppercase font-semibold">{{ $m->role_group }}</td>
                        <td class="py-3 pr-4 text-xs text-[var(--phr-text-muted)]">{{ $m->location ?: '-' }}</td>
                        <td class="py-3 text-right space-x-2 text-xs font-semibold">
                            <a href="{{ route('admin.leadership.edit', $m) }}" class="text-[var(--phr-secondary)] hover:underline">Edit</a>
                            <form method="POST" action="{{ route('admin.leadership.destroy', $m) }}" class="inline" onsubmit="return confirm('Remove this profile?')">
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
