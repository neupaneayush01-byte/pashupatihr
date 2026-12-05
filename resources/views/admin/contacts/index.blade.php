<x-layouts.admin title="Enquiries & Contact Messages">
    <div class="flex flex-wrap items-center justify-between gap-4 mb-6">
        <div class="flex flex-wrap gap-2 text-xs font-semibold">
            <a href="{{ route('admin.contacts.index') }}" class="rounded-full px-3.5 py-1.5 {{ !$status ? 'bg-[var(--phr-primary)] text-white' : 'border border-[var(--phr-border)]' }}">All</a>
            @foreach(\App\Models\ContactMessage::STATUSES as $st)
                <a href="{{ route('admin.contacts.index', ['status' => $st]) }}" class="rounded-full px-3.5 py-1.5 {{ $status === $st ? 'bg-[var(--phr-primary)] text-white' : 'border border-[var(--phr-border)]' }}">{{ ucfirst($st) }}</a>
            @endforeach
        </div>

        <form method="GET" action="{{ route('admin.contacts.index') }}" class="flex gap-2">
            <input type="text" name="q" value="{{ $search }}" placeholder="Search name, email, phone..."
                   class="rounded-xl border border-[var(--phr-border-strong)] bg-[var(--phr-surface)] px-3.5 py-2 text-sm">
            <button type="submit" class="rounded-xl bg-[var(--phr-secondary)] px-4 py-2 text-sm font-semibold text-white">Search</button>
        </form>
    </div>

    <div class="phr-card p-6 overflow-x-auto">
        <table class="w-full text-left text-sm">
            <thead>
                <tr class="border-b border-[var(--phr-border)] text-[var(--phr-text-muted)]">
                    <th class="py-2 pr-4">Sender</th>
                    <th class="py-2 pr-4">Subject & Message</th>
                    <th class="py-2 pr-4">Date</th>
                    <th class="py-2 pr-4">Status</th>
                    <th class="py-2 text-right">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($messages as $msg)
                    <tr class="border-b border-[var(--phr-border)]/60 align-top">
                        <td class="py-3 pr-4">
                            <div class="font-bold">{{ $msg->name }}</div>
                            <div class="text-xs text-[var(--phr-text-muted)]">{{ $msg->email }}</div>
                            <div class="text-xs text-[var(--phr-text-muted)]">{{ $msg->phone }}</div>
                        </td>
                        <td class="py-3 pr-4 max-w-md">
                            @if($msg->subject)
                                <div class="font-semibold text-xs text-[var(--phr-primary)]">{{ $msg->subject }}</div>
                            @endif
                            <p class="text-xs sm:text-sm text-[var(--phr-text-secondary)] mt-0.5">{{ $msg->message }}</p>
                        </td>
                        <td class="py-3 pr-4 text-xs text-[var(--phr-text-muted)] whitespace-nowrap">{{ $msg->created_at?->format('d M Y, h:i A') }}</td>
                        <td class="py-3 pr-4">
                            <form method="POST" action="{{ route('admin.contacts.status', $msg) }}" class="flex items-center gap-1.5">
                                @csrf @method('PATCH')
                                <select name="status" class="rounded-lg border border-[var(--phr-border-strong)] bg-[var(--phr-bg)] px-2 py-1 text-xs">
                                    @foreach(\App\Models\ContactMessage::STATUSES as $st)
                                        <option value="{{ $st }}" @selected($msg->status === $st)>{{ ucfirst($st) }}</option>
                                    @endforeach
                                </select>
                                <button type="submit" class="rounded-lg bg-[var(--phr-primary)] px-2.5 py-1 text-xs font-semibold text-white">Save</button>
                            </form>
                        </td>
                        <td class="py-3 text-right">
                            <form method="POST" action="{{ route('admin.contacts.destroy', $msg) }}" onsubmit="return confirm('Delete this enquiry?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="text-xs font-semibold text-red-600 hover:underline">Delete</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="py-6 text-center text-[var(--phr-text-muted)]">No enquiries found.</td></tr>
                @endforelse
            </tbody>
        </table>
        <div class="mt-4">{{ $messages->links() }}</div>
    </div>
</x-layouts.admin>
