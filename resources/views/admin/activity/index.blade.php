<x-layouts.admin title="Admin Activity Logs">
    <div class="phr-card p-6 overflow-x-auto">
        <table class="w-full text-left text-sm">
            <thead>
                <tr class="border-b border-[var(--phr-border)] text-[var(--phr-text-muted)]">
                    <th class="py-2 pr-4">Time</th>
                    <th class="py-2 pr-4">User</th>
                    <th class="py-2 pr-4">Action</th>
                    <th class="py-2 pr-4">Description</th>
                    <th class="py-2">IP Address</th>
                </tr>
            </thead>
            <tbody>
                @forelse($logs as $log)
                    <tr class="border-b border-[var(--phr-border)]/60">
                        <td class="py-3 pr-4 text-xs text-[var(--phr-text-muted)] whitespace-nowrap">{{ $log->created_at?->format('d M Y, h:i A') }}</td>
                        <td class="py-3 pr-4 font-semibold">{{ $log->user?->name ?? 'System' }}</td>
                        <td class="py-3 pr-4"><code class="rounded bg-[var(--phr-bg-alt)] px-2 py-0.5 text-xs">{{ $log->action }}</code></td>
                        <td class="py-3 pr-4">{{ $log->description }}</td>
                        <td class="py-3 text-xs text-[var(--phr-text-muted)]">{{ $log->ip_address }}</td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="py-6 text-center text-[var(--phr-text-muted)]">No audit events recorded yet.</td></tr>
                @endforelse
            </tbody>
        </table>
        <div class="mt-4">{{ $logs->links() }}</div>
    </div>
</x-layouts.admin>
