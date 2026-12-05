<x-layouts.admin title="Permissions Manager">
    <div class="phr-card p-6">
        <div class="mb-6 flex flex-wrap items-start justify-between gap-4 border-b border-[var(--phr-border)] pb-5">
            <div>
                <h2 class="text-lg font-extrabold text-[var(--phr-text)] flex items-center gap-2">
                    <span class="inline-flex h-8 w-8 items-center justify-center rounded-lg bg-emerald-500/15 text-emerald-600">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                    </span>
                    User Permission Overrides
                </h2>
                <p class="mt-1 text-xs sm:text-sm text-[var(--phr-muted)]">
                    Manage user-specific portal permissions. Checked items grant module access. Until saved per user, accounts inherit their role-based defaults.
                    The Owner account (<span class="font-semibold text-[var(--phr-primary)]">cao.ayushneupane@gmail.com</span>) always retains unrestricted access.
                </p>
            </div>

            <a href="{{ route('admin.users.index') }}" class="rounded-xl border border-[var(--phr-border)] px-4 py-2 text-xs font-semibold hover:bg-[var(--phr-bg)] transition">
                Manage Users
            </a>
        </div>

        @if($users->isEmpty())
            <div class="rounded-2xl border border-dashed border-[var(--phr-border)] p-10 text-center text-sm text-[var(--phr-muted)]">
                No secondary staff, admin, or agent users exist yet. Create users from <a href="{{ route('admin.users.create') }}" class="font-semibold text-[var(--phr-primary)] underline">Users & Agents</a> to configure custom permissions.
            </div>
        @else
            <form method="POST" action="{{ route('portal.permissions.update') }}">
                @csrf
                @method('PATCH')

                <div class="overflow-x-auto rounded-2xl border border-[var(--phr-border)]">
                    <table class="w-full text-left text-xs sm:text-sm">
                        <thead class="bg-slate-900/95 text-[11px] font-bold uppercase tracking-wider text-emerald-400">
                            <tr>
                                <th class="px-4 py-3.5 min-w-[210px]">User</th>
                                <th class="px-4 py-3.5 text-center">Role</th>
                                @foreach($modules as $permKey => $permLabel)
                                    <th class="px-3 py-3.5 text-center min-w-[110px]">{{ $permLabel }}</th>
                                @endforeach
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-[var(--phr-border)]">
                            @foreach($users as $managedUser)
                                <tr class="hover:bg-[var(--phr-bg)]/60 transition">
                                    <td class="px-4 py-3.5">
                                        <p class="font-bold text-[var(--phr-text)]">{{ $managedUser->name }}</p>
                                        <p class="text-[11px] text-[var(--phr-muted)]">{{ $managedUser->email }}</p>
                                    </td>
                                    <td class="px-4 py-3.5 text-center">
                                        <span class="inline-flex rounded-full border px-2.5 py-0.5 text-[11px] font-semibold
                                            {{ $managedUser->role === 'admin' ? 'border-emerald-500/40 bg-emerald-500/10 text-emerald-600' : ($managedUser->role === 'staff' ? 'border-sky-500/40 bg-sky-500/10 text-sky-600' : 'border-amber-500/40 bg-amber-500/10 text-amber-600') }}">
                                            {{ ucfirst($managedUser->role) }}
                                        </span>
                                    </td>
                                    @foreach($modules as $permKey => $permLabel)
                                        <td class="px-3 py-3.5 text-center">
                                            <label class="inline-flex items-center justify-center p-1 cursor-pointer">
                                                <input type="checkbox"
                                                       name="permissions[{{ $managedUser->id }}][{{ $permKey }}]"
                                                       value="1"
                                                       @checked($managedUser->hasPermission($permKey))
                                                       class="h-4 w-4 rounded border-slate-400 text-[var(--phr-primary)] focus:ring-[var(--phr-primary)]">
                                                <span class="sr-only">{{ $managedUser->name }} - {{ $permLabel }}</span>
                                            </label>
                                        </td>
                                    @endforeach
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="mt-6 flex items-center justify-end gap-3">
                    <button type="submit" class="phr-btn-primary px-6 py-2.5 text-sm">
                        Save Permission Overrides
                    </button>
                </div>
            </form>
        @endif
    </div>
</x-layouts.admin>
