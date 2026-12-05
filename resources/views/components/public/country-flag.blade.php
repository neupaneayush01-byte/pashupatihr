@props(['code' => '', 'class' => 'h-12 w-16 rounded-lg shadow-sm border border-black/10 overflow-hidden shrink-0'])
@php($iso = strtolower(trim((string) $code)))

<div {{ $attributes->merge(['class' => $class]) }} aria-hidden="true">
    @switch($iso)
        @case('ae')
            {{-- United Arab Emirates --}}
            <svg viewBox="0 0 64 48" class="h-full w-full block">
                <rect width="64" height="16" y="0" fill="#00732F"/>
                <rect width="64" height="16" y="16" fill="#FFFFFF"/>
                <rect width="64" height="16" y="32" fill="#000000"/>
                <rect width="16" height="48" x="0" y="0" fill="#FF0000"/>
            </svg>
            @break

        @case('qa')
            {{-- Qatar --}}
            <svg viewBox="0 0 64 48" class="h-full w-full block">
                <rect width="64" height="48" fill="#8D1B3D"/>
                <polygon points="0,0 18,0 24,3 18,6 24,9 18,12 24,15 18,18 24,21 18,24 24,27 18,30 24,33 18,36 24,39 18,42 24,45 18,48 0,48" fill="#FFFFFF"/>
            </svg>
            @break

        @case('kw')
            {{-- Kuwait --}}
            <svg viewBox="0 0 64 48" class="h-full w-full block">
                <rect width="64" height="16" y="0" fill="#007A3D"/>
                <rect width="64" height="16" y="16" fill="#FFFFFF"/>
                <rect width="64" height="16" y="32" fill="#CE1126"/>
                <polygon points="0,0 18,16 18,32 0,48" fill="#000000"/>
            </svg>
            @break

        @case('om')
            {{-- Oman --}}
            <svg viewBox="0 0 64 48" class="h-full w-full block">
                <rect width="64" height="16" y="0" fill="#FFFFFF"/>
                <rect width="64" height="16" y="16" fill="#DB161B"/>
                <rect width="64" height="16" y="32" fill="#008000"/>
                <rect width="18" height="48" x="0" y="0" fill="#DB161B"/>
                <g stroke="#FFFFFF" stroke-width="1.6" fill="none">
                    <path d="M5 10 L13 18 M13 10 L5 18"/>
                    <circle cx="9" cy="11" r="2.2"/>
                </g>
            </svg>
            @break

        @case('sa')
            {{-- Saudi Arabia --}}
            <svg viewBox="0 0 64 48" class="h-full w-full block">
                <rect width="64" height="48" fill="#006C35"/>
                <g fill="#FFFFFF">
                    <path d="M16 17h32v2.4H16zM19 22h26v2.2H19zM22 14h4v3h-4zM30 14h4v3h-4zM38 14h4v3h-4z"/>
                    <path d="M17 31h28l3-1.8-3-1.2H17v3zm29-2h3v2h-3z"/>
                </g>
            </svg>
            @break

        @case('my')
            {{-- Malaysia --}}
            <svg viewBox="0 0 64 48" class="h-full w-full block">
                <rect width="64" height="48" fill="#FFFFFF"/>
                @for($i = 0; $i < 14; $i += 2)
                    <rect width="64" height="3.43" y="{{ $i * 3.43 }}" fill="#CC0001"/>
                @endfor
                <rect width="34" height="27.4" x="0" y="0" fill="#010066"/>
                <circle cx="14" cy="13.7" r="7.2" fill="#FFCC00"/>
                <circle cx="16.2" cy="13.7" r="5.8" fill="#010066"/>
                <polygon points="23.5,8.5 24.8,12 28.5,12 25.5,14.2 26.7,17.8 23.5,15.6 20.3,17.8 21.5,14.2 18.5,12 22.2,12" fill="#FFCC00"/>
            </svg>
            @break

        @case('jp')
            {{-- Japan --}}
            <svg viewBox="0 0 64 48" class="h-full w-full block">
                <rect width="64" height="48" fill="#FFFFFF"/>
                <circle cx="32" cy="24" r="12" fill="#BC002D"/>
            </svg>
            @break

        @default
            {{-- Global / Fallback --}}
            <svg viewBox="0 0 64 48" class="h-full w-full block bg-[#EFF6FF]">
                <circle cx="32" cy="24" r="16" fill="none" stroke="#0D47A1" stroke-width="2.5"/>
                <ellipse cx="32" cy="24" rx="8" ry="16" fill="none" stroke="#0D47A1" stroke-width="2"/>
                <line x1="16" y1="24" x2="48" y2="24" stroke="#0D47A1" stroke-width="2"/>
                <line x1="19" y1="15" x2="45" y2="15" stroke="#0D47A1" stroke-width="1.6"/>
                <line x1="19" y1="33" x2="45" y2="33" stroke="#0D47A1" stroke-width="1.6"/>
            </svg>
    @endswitch
</div>
