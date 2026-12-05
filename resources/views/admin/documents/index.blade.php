<x-layouts.admin title="Documents & Brochures">
    <div class="mb-6">
        <a href="{{ route('admin.documents.create') }}" class="phr-btn-primary text-sm">+ Upload Document</a>
    </div>
    <div class="phr-card p-6 overflow-x-auto">
        <table class="w-full text-left text-sm">
            <thead>
                <tr class="border-b border-[var(--phr-border)] text-[var(--phr-text-muted)]">
                    <th class="py-2 pr-4">Title</th>
                    <th class="py-2 pr-4">Category</th>
                    <th class="py-2 pr-4">File</th>
                    <th class="py-2 text-right">Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($documents as $doc)
                    <tr class="border-b border-[var(--phr-border)]/60">
                        <td class="py-3 pr-4">
                            <div class="font-bold">{{ $doc->title }}</div>
                            <div class="text-xs text-[var(--phr-text-muted)]">{{ $doc->description }}</div>
                        </td>
                        <td class="py-3 pr-4 text-xs font-semibold uppercase">{{ str_replace('_', ' ', $doc->category) }}</td>
                        <td class="py-3 pr-4 text-xs"><a href="{{ $doc->fileUrl() }}" target="_blank" class="text-[var(--phr-secondary)] hover:underline">{{ $doc->file_path }}</a></td>
                        <td class="py-3 text-right space-x-2 text-xs font-semibold">
                            <a href="{{ route('admin.documents.edit', $doc) }}" class="text-[var(--phr-secondary)] hover:underline">Edit</a>
                            <form method="POST" action="{{ route('admin.documents.destroy', $doc) }}" class="inline" onsubmit="return confirm('Delete this document?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="text-red-600 hover:underline">Delete</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
        <div class="mt-4">{{ $documents->links() }}</div>
    </div>
</x-layouts.admin>
