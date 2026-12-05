<x-layouts.public
    :title="$page->meta_title ?: $page->title . ' | Pashupati HR Solution Pvt. Ltd.'"
    :description="$page->meta_description"
    :canonical="$page->canonical_url"
    :schemas="$schemas">

    <x-public.page-hero
        :title="$page->title"
        :subtitle="$page->subtitle"
        image="images/recp.webp"
        :breadcrumbs="[['name' => $page->title]]" />

    <section class="py-16">
        <div class="phr-container max-w-4xl">
            <article class="phr-card p-8 sm:p-10 space-y-4 text-base leading-relaxed text-[var(--phr-text-secondary)] [&_h3]:text-xl [&_h3]:font-bold [&_h3]:text-[var(--phr-primary)] [&_h3]:mt-6 [&_ul]:list-disc [&_ul]:pl-5 [&_ul]:space-y-2">
                {!! $page->content !!}
            </article>
        </div>
    </section>
</x-layouts.public>
