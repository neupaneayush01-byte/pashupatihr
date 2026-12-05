@props(['items' => []])

<nav aria-label="Breadcrumb" class="mb-4 flex flex-wrap items-center gap-2 text-xs sm:text-sm text-emerald-100/90">
    <a href="{{ route('home') }}" class="hover:text-white transition">Home</a>
    @foreach($items as $item)
        <span aria-hidden="true" class="text-emerald-300/60">/</span>
        @if(!empty($item['url']) && !$loop->last)
            <a href="{{ $item['url'] }}" class="hover:text-white transition">{{ $item['name'] }}</a>
        @else
            <span class="font-semibold text-white" aria-current="page">{{ $item['name'] }}</span>
        @endif
    @endforeach
</nav>
