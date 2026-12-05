<x-layouts.admin title="Gallery Management">
    <div class="mb-6">
        <a href="{{ route('admin.gallery.create') }}" class="phr-btn-primary text-sm">+ Upload Gallery Photo</a>
    </div>
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
        @foreach($items as $item)
            <div class="phr-card overflow-hidden flex flex-col">
                <img src="{{ $item->imageUrl() }}" alt="{{ $item->title }}" class="h-44 w-full object-cover">
                <div class="p-4 flex-1 flex flex-col justify-between">
                    <div>
                        <span class="text-[11px] font-bold uppercase text-[var(--phr-accent)]">{{ $item->category }}</span>
                        <h2 class="font-bold text-sm mt-0.5">{{ $item->title }}</h2>
                        @if($item->caption)
                            <p class="text-xs text-[var(--phr-text-muted)] mt-1">{{ $item->caption }}</p>
                        @endif
                    </div>
                    <div class="mt-4 pt-3 border-t border-[var(--phr-border)] flex justify-between text-xs font-semibold">
                        <a href="{{ route('admin.gallery.edit', $item) }}" class="text-[var(--phr-secondary)] hover:underline">Edit</a>
                        <form method="POST" action="{{ route('admin.gallery.destroy', $item) }}" onsubmit="return confirm('Delete this photo?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="text-red-600 hover:underline">Delete</button>
                        </form>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
    <div class="mt-6">{{ $items->links() }}</div>
</x-layouts.admin>
