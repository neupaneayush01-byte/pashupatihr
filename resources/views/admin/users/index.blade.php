<x-layouts.admin title="Users, Staff Positions & Agents">
    <div class="flex flex-wrap items-center justify-between gap-4 mb-6">
        <a href="{{ route('admin.users.create') }}" class="phr-btn-primary text-sm">+ Add User / Agent</a>

        @if(count($allowedRoles) > 1)
            <div class="flex flex-wrap gap-2 text-xs font-semibold">
                <a href="{{ route('admin.users.index') }}" class="rounded-full px-3.5 py-1.5 {{ !$role ? 'bg-[var(--phr-primary)] text-white' : 'border border-[var(--phr-border)]' }}">All</a>
                @foreach($allowedRoles as $r)
                    <a href="{{ route('admin.users.index', ['role' => $r]) }}" class="rounded-full px-3.5 py-1.5 {{ $role === $r ? 'bg-[var(--phr-primary)] text-white' : 'border border-[var(--phr-border)]' }}">{{ ucfirst($r) }}</a>
                @endforeach
            </div>
        @endif
    </div>

    <div class="phr-card p-6 overflow-x-auto">
        <table class="w-full text-left text-xs sm:text-sm">
            <thead>
                <tr class="border-b border-[var(--phr-border)] text-[var(--phr-text-muted)]">
                    <th class="py-2.5 pr-4">User</th>
                    <th class="py-2.5 pr-4">Contact</th>
                    <th class="py-2.5 pr-4">Role &amp; Position</th>
                    <th class="py-2.5 pr-4">Status</th>
                    <th class="py-2.5 pr-4">Last Login</th>
                    <th class="py-2.5 text-right">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($users as $u)
                    <tr class="border-b border-[var(--phr-border)]/60">
                        <td class="py-3 pr-4 flex items-center gap-3">
                            @if($u->photoUrl())
                                <img src="{{ $u->photoUrl() }}" alt="{{ $u->name }}" class="h-10 w-10 rounded-full object-cover shrink-0">
                            @else
                                <div class="flex h-10 w-10 items-center justify-center rounded-full bg-[var(--phr-primary-soft)] font-bold text-[var(--phr-primary)] shrink-0">{{ strtoupper(substr($u->name, 0, 1)) }}</div>
                            @endif
                            <span class="font-bold">{{ $u->name }}</span>
                        </td>
                        <td class="py-3 pr-4 text-xs">
                            <div>{{ $u->email }}</div>
                            <div class="text-[var(--phr-text-muted)]">{{ $u->phone }}</div>
                        </td>
                        <td class="py-3 pr-4">
                            <span class="rounded-full bg-[var(--phr-secondary-soft)] px-2.5 py-0.5 text-xs font-bold text-[var(--phr-secondary)]">
                                {{ $u->displayRole() }}
                            </span>
                        </td>
                        <td class="py-3 pr-4">
                            <span class="rounded-full px-2.5 py-0.5 text-xs font-bold {{ $u->status === 'active' ? 'bg-emerald-100 text-emerald-800' : 'bg-red-100 text-red-800' }}">
                                {{ ucfirst($u->status) }}
                            </span>
                        </td>
                        <td class="py-3 pr-4 text-xs text-[var(--phr-text-muted)]">{{ $u->last_login?->format('d M Y, h:i A') ?? 'Never' }}</td>
                        <td class="py-3 text-right space-x-2 text-xs font-semibold whitespace-nowrap">
                            <a href="{{ route('admin.users.edit', $u) }}" class="text-[var(--phr-secondary)] hover:underline">Edit</a>
                            @if($u->id !== auth()->id() && ! $u->isOwner())
                                <form method="POST" action="{{ route('admin.users.toggle-status', $u) }}" class="inline">
                                    @csrf @method('PATCH')
                                    <button type="submit" class="text-amber-600 hover:underline">{{ $u->status === 'active' ? 'Disable' : 'Enable' }}</button>
                                </form>
                            @endif
                            <form method="POST" action="{{ route('admin.users.reset-password', $u) }}" class="inline" onsubmit="return confirm('Generate a new login credential for this user?')">
                                @csrf
                                <button type="submit" class="text-[var(--phr-primary)] hover:underline">{{ $u->isAgent() ? 'Reset PIN' : 'Reset Password' }}</button>
                            </form>
                            @if($u->id !== auth()->id() && ! $u->isOwner())
                                <form method="POST" action="{{ route('admin.users.destroy', $u) }}" class="inline" onsubmit="return confirm('Permanently delete this user and their records from database?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="text-red-600 hover:underline">Delete</button>
                                </form>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="py-8 text-center text-[var(--phr-text-muted)]">No user accounts found.</td></tr>
                @endforelse
            </tbody>
        </table>
        <div class="mt-4">{{ $users->links() }}</div>
    </div>
</x-layouts.admin>
