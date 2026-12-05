<x-layouts.public
    :title="$page?->meta_title ?? 'Mission, Vision & Objectives | Pashupati HR Solution'"
    :description="$page?->meta_description ?? 'Our Mission, Vision, and Objectives at Pashupati HR Solution Pvt. Ltd.'"
    :schemas="$schemas">

    <x-public.page-hero
        title="Our Mission, Vision & Objectives"
        subtitle="Guided by ethical manpower mobilization, mutual trust, and sustainable international workforce partnerships."
        badge="Corporate Purpose"
        image="images/recp.webp"
        :breadcrumbs="[['name' => 'Vision & Mission']]" />

    <section class="py-20">
        <div class="phr-container grid grid-cols-1 lg:grid-cols-3 gap-8">
            <article class="phr-card phr-card-hover p-8">
                <div class="mb-5 flex h-14 w-14 items-center justify-center rounded-2xl bg-[var(--phr-primary)] text-white">
                    <svg class="h-7 w-7" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                </div>
                <h2 class="text-2xl font-extrabold text-[var(--phr-text)] mb-3">Our Mission</h2>
                <p class="text-sm leading-relaxed text-[var(--phr-text-muted)]">
                    Pashupati HR Solution (P.) Ltd. specializes in helping to provide right human resources to the clients in all aspects/features of the business start-up cycle from concept to operation.
                </p>
            </article>

            <article class="phr-card phr-card-hover p-8">
                <div class="mb-5 flex h-14 w-14 items-center justify-center rounded-2xl bg-[var(--phr-secondary)] text-white">
                    <svg class="h-7 w-7" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                </div>
                <h2 class="text-2xl font-extrabold text-[var(--phr-text)] mb-3">Our Vision</h2>
                <p class="text-sm leading-relaxed text-[var(--phr-text-muted)]">
                    The vision of Pashupati HR Solution (P.) Ltd. is to be a recognized and well known leader in the region by fulfilling the dream of clients, i.e. foreign companies, via providing manpower recruiting services to foreign companies. This will assist to strengthen the financial condition of the country as well as the employers, achieving rapid profitable growth by ensuring clients' needs are satisfied in an efficient and cost-effective manner.
                </p>
            </article>

            <article class="phr-card phr-card-hover p-8">
                <div class="mb-5 flex h-14 w-14 items-center justify-center rounded-2xl bg-[var(--phr-accent)] text-white">
                    <svg class="h-7 w-7" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </div>
                <h2 class="text-2xl font-extrabold text-[var(--phr-text)] mb-3">Our Objectives</h2>
                <ul class="space-y-2.5 text-sm leading-relaxed text-[var(--phr-text-muted)] list-disc list-inside">
                    <li>To provide global overseas employment opportunity for qualified, skilled, trained, sincere and enthusiastic Nepalese workers.</li>
                    <li>To make a trustworthy connection between employee and the employer.</li>
                    <li>To assist in uplifting the country's economic status by providing quality and qualified manpower to the world.</li>
                    <li>To help share, learn and explore further advancement for Nepalese manpower.</li>
                    <li>To provide efficient and effective human resources and help reduce unemployment.</li>
                </ul>
            </article>
        </div>
    </section>
</x-layouts.public>
