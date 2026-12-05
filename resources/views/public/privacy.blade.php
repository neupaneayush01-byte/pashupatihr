<x-layouts.public
    :title="$page?->meta_title ?? 'Privacy Policy | Pashupati HR Solution Pvt. Ltd.'"
    :description="$page?->meta_description ?? 'Official Privacy Policy and Data Protection notice of Pashupati HR Solution Pvt. Ltd.'"
    :schemas="$schemas">

    <x-public.page-hero
        :title="$page?->title ?? 'Privacy Policy & Data Protection'"
        :subtitle="$page?->subtitle ?? 'How Pashupati HR Solution Pvt. Ltd. collects, protects, and processes candidate and employer data.'"
        badge="Legal & Privacy"
        image="images/recp.webp"
        :breadcrumbs="[['name' => 'Privacy Policy']]" />

    <section class="py-16">
        <div class="phr-container max-w-4xl">
            <article class="phr-card p-8 sm:p-10 space-y-4 text-base leading-relaxed text-[var(--phr-text-secondary)] [&_h3]:text-xl [&_h3]:font-bold [&_h3]:text-[var(--phr-primary)] [&_h3]:mt-6 [&_ul]:list-disc [&_ul]:pl-5 [&_ul]:space-y-2">
                @if($page?->content)
                    {!! $page->content !!}
                @else
                    <p>Pashupati HR Solution Pvt. Ltd. (Gov. Lic. No. 1400/074/075) safeguards candidate and employer data strictly for lawful overseas employment processing.</p>
                @endif
            </article>
        </div>
    </section>
</x-layouts.public>
