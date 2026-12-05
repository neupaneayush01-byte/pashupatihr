<x-layouts.public
    title="Brochure & Official Documents | Pashupati HR Solution Pvt. Ltd."
    description="View verified Nepal government licenses, PAN certificate, Ijajat Patra, and download official brochures and demand letter packages."
    :schemas="$schemas">

    <x-public.page-hero
        title="Brochure & Official Documents"
        subtitle="Official company licenses, government registrations, and downloadable recruitment documentation ensuring full transparency and compliance."
        badge="Compliance & Downloads"
        image="images/recp.webp"
        :breadcrumbs="[['name' => 'Brochure & Documents']]" />

    <section class="py-20 space-y-20 reveal-on-scroll">
        <!-- Official Documents -->
        <div class="phr-container">
            <h2 class="text-center text-3xl font-extrabold text-[var(--phr-primary)] mb-10">Official Government Documents</h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-7">
                @foreach($officialDocs as $doc)
                    @php
                        $thumb = pathinfo($doc->file_path, PATHINFO_FILENAME).'_thumb.webp';
                        $thumbUrl = file_exists(public_path('files/documents/'.$thumb)) ? asset('files/documents/'.$thumb) : $doc->fileUrl();
                    @endphp
                    <article class="phr-card phr-card-hover overflow-hidden flex flex-col">
                        <div class="bg-white p-4 h-56 flex items-center justify-center border-b border-[var(--phr-border)]">
                            <img src="{{ $thumbUrl }}" alt="{{ $doc->title }}" loading="lazy" class="max-h-full w-auto object-contain">
                        </div>
                        <div class="p-5 flex-1 flex flex-col justify-between text-center">
                            <div>
                                <h3 class="text-base font-bold text-[var(--phr-text)]">{{ $doc->title }}</h3>
                                @if($doc->description)
                                    <p class="mt-1.5 text-xs text-[var(--phr-text-muted)]">{{ $doc->description }}</p>
                                @endif
                            </div>
                            <a href="{{ $doc->fileUrl() }}" target="_blank" rel="noopener noreferrer"
                               class="mt-4 phr-btn-primary text-xs py-2">
                                View Full Scan
                            </a>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>

        <!-- Downloadable Files -->
        <div class="phr-container">
            <h2 class="text-center text-3xl font-extrabold text-[var(--phr-secondary)] mb-10">Company Profile & Demand Downloads</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-7">
                @foreach($downloads as $doc)
                    <article class="phr-card phr-card-hover p-7 text-center flex flex-col justify-between">
                        <div>
                            <div class="mx-auto mb-4 flex h-14 w-14 items-center justify-center rounded-2xl bg-[var(--phr-secondary-soft)] text-sm font-extrabold uppercase text-[var(--phr-secondary)]">
                                {{ strtoupper($doc->file_type ?: 'DOC') }}
                            </div>
                            <h3 class="text-base font-bold text-[var(--phr-text)]">{{ $doc->title }}</h3>
                            @if($doc->description)
                                <p class="mt-2 text-xs leading-relaxed text-[var(--phr-text-muted)]">{{ $doc->description }}</p>
                            @endif
                        </div>
                        <a href="{{ $doc->fileUrl() }}" download class="mt-5 phr-btn-accent text-xs py-2.5">
                            Download ({{ strtoupper($doc->file_type) }})
                        </a>
                    </article>
                @endforeach
            </div>
        </div>
    </section>
</x-layouts.public>
