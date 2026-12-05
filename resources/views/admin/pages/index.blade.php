<x-layouts.admin title="Page Management & SEO">
    <div class="mb-6 flex justify-between items-center">
        <a href="{{ route('admin.pages.create') }}" class="phr-btn-primary text-sm">+ Create New Page</a>
    </div>

    <div class="phr-card p-6 overflow-x-auto">
        <table class="w-full text-left text-sm">
            <thead>
                <tr class="border-b border-[var(--phr-border)] text-[var(--phr-text-muted)]">
                    <th class="py-2 pr-4">Title</th>
                    <th class="py-2 pr-4">Slug</th>
                    <th class="py-2 pr-4">SEO Title</th>
                    <th class="py-2 pr-4">Status</th>
                    <th class="py-2 text-right">Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($pages as $page)
                    <tr class="border-b border-[var(--phr-border)]/60">
                        <td class="py-3 pr-4 font-bold">{{ $page->title }}</td>
                        <td class="py-3 pr-4 text-xs text-[var(--phr-text-muted)]">/pages/{{ $page->slug }}</td>
                        <td class="py-3 pr-4 text-xs">{{ Str::limit($page->meta_title, 45) ?: '-' }}</td>
                        <td class="py-3 pr-4">
                            <span class="rounded-full px-2.5 py-0.5 text-xs font-bold {{ $page->is_published ? 'bg-emerald-100 text-emerald-800' : 'bg-slate-100 text-slate-700' }}">
                                {{ $page->is_published ? 'Published' : 'Draft' }}
                            </span>
                        </td>
                        <td class="py-3 text-right space-x-2 text-xs font-semibold">
                            <a href="{{ route('admin.pages.edit', $page) }}" class="text-[var(--phr-secondary)] hover:underline">Edit</a>
                            <form method="POST" action="{{ route('admin.pages.toggle-publish', $page) }}" class="inline">
                                @csrf @method('PATCH')
                                <button type="submit" class="text-[var(--phr-primary)] hover:underline">
                                    {{ $page->is_published ? 'Unpublish' : 'Publish' }}
                                </button>
                            </form>
                            @if(!$page->is_system)
                                <form method="POST" action="{{ route('admin.pages.destroy', $page) }}" class="inline" onsubmit="return confirm('Delete this page?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="text-red-600 hover:underline">Delete</button>
                                </form>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
        <div class="mt-4">{{ $pages->links() }}</div>
    </div>
</x-layouts.admin>
