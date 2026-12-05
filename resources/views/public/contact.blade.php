@php
    $address = $siteSettings['head_office_address'] ?? 'Battisputali-9 (Bijay Chowk), Gaushala, Kathmandu, Nepal';
    $branch = $siteSettings['branch_office_address'] ?? 'Itahari, Sunsari, Nepal';
    $phonePrimary = $siteSettings['phone_primary'] ?? '+977-01-5923100';
    $phoneSecondary = $siteSettings['phone_secondary'] ?? '+977-9700196777';
    $email = $siteSettings['email'] ?? 'pashupatihr17@gmail.com';
    $mapUrl = $siteSettings['map_embed_url'] ?? '';
@endphp

<x-layouts.public
    title="Contact Us | Pashupati HR Solution Pvt. Ltd."
    description="Contact Pashupati HR Solution Pvt. Ltd. in Kathmandu, Nepal for manpower recruitment inquiries, employer partnerships, or applicant support."
    :schemas="$schemas">

    <x-public.page-hero
        title="Contact Us"
        subtitle="Reach out for international recruitment inquiries, employer partnerships, or candidate support."
        badge="Get in Touch"
        image="images/recp.webp"
        :breadcrumbs="[['name' => 'Contact Us']]" />

    <section class="py-20">
        <div class="phr-container grid grid-cols-1 lg:grid-cols-12 gap-10">
            <!-- Office Information -->
            <div class="lg:col-span-5 space-y-6">
                <div class="phr-card p-8 space-y-6">
                    <h2 class="text-2xl font-extrabold text-[var(--phr-primary)]">Our Offices</h2>

                    <div>
                        <h3 class="text-sm font-bold uppercase tracking-wider text-[var(--phr-text-muted)]">Head Office</h3>
                        <p class="mt-1 text-base font-medium text-[var(--phr-text)]">{{ $address }}</p>
                        <p class="text-xs text-[var(--phr-text-muted)]">{{ $siteSettings['po_box'] ?? 'P.O. Box: 8975, EPC 5516' }}</p>
                    </div>

                    <div>
                        <h3 class="text-sm font-bold uppercase tracking-wider text-[var(--phr-text-muted)]">Branch Office</h3>
                        <p class="mt-1 text-base font-medium text-[var(--phr-text)]">{{ $branch }}</p>
                    </div>

                    <div>
                        <h3 class="text-sm font-bold uppercase tracking-wider text-[var(--phr-text-muted)]">Phone</h3>
                        <p class="mt-1 text-base font-medium text-[var(--phr-text)]">{{ $phonePrimary }} / {{ $phoneSecondary }}</p>
                    </div>

                    <div>
                        <h3 class="text-sm font-bold uppercase tracking-wider text-[var(--phr-text-muted)]">Email</h3>
                        <a href="mailto:{{ $email }}" class="mt-1 inline-block text-base font-medium text-[var(--phr-secondary)] hover:underline">{{ $email }}</a>
                    </div>
                </div>
            </div>

            <!-- Contact Form -->
            <div class="lg:col-span-7">
                <div class="phr-card p-8">
                    <h2 class="text-2xl font-extrabold text-[var(--phr-text)] mb-6">Send Us a Message</h2>

                    @if(session('success'))
                        <div class="mb-6 rounded-xl border border-emerald-200 bg-emerald-50 p-4 text-sm font-medium text-emerald-800 dark:border-emerald-900/50 dark:bg-emerald-950/40 dark:text-emerald-200" role="status">
                            {{ session('success') }}
                        </div>
                    @endif

                    @if($errors->any())
                        <div class="mb-6 rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-800 dark:border-red-900/50 dark:bg-red-950/40 dark:text-red-200" role="alert">
                            <ul class="list-disc list-inside space-y-1">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form method="POST" action="{{ route('contact.store') }}" class="space-y-4">
                        @csrf
                        <div class="hidden" aria-hidden="true">
                            <label for="website">Website</label>
                            <input id="website" type="text" name="website" tabindex="-1" autocomplete="off">
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label for="contact-name" class="block text-sm font-semibold mb-1.5">Your Name <span class="text-red-600">*</span></label>
                                <input id="contact-name" type="text" name="name" value="{{ old('name') }}" required
                                       class="w-full rounded-xl border border-[var(--phr-border-strong)] bg-[var(--phr-bg)] px-4 py-3 text-sm">
                            </div>
                            <div>
                                <label for="contact-email" class="block text-sm font-semibold mb-1.5">Email Address <span class="text-red-600">*</span></label>
                                <input id="contact-email" type="email" name="email" value="{{ old('email') }}" required
                                       class="w-full rounded-xl border border-[var(--phr-border-strong)] bg-[var(--phr-bg)] px-4 py-3 text-sm">
                            </div>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label for="contact-phone" class="block text-sm font-semibold mb-1.5">Phone Number <span class="text-red-600">*</span></label>
                                <input id="contact-phone" type="text" name="phone" value="{{ old('phone') }}" required
                                       class="w-full rounded-xl border border-[var(--phr-border-strong)] bg-[var(--phr-bg)] px-4 py-3 text-sm">
                            </div>
                            <div>
                                <label for="contact-subject" class="block text-sm font-semibold mb-1.5">Subject</label>
                                <input id="contact-subject" type="text" name="subject" value="{{ old('subject') }}"
                                       class="w-full rounded-xl border border-[var(--phr-border-strong)] bg-[var(--phr-bg)] px-4 py-3 text-sm">
                            </div>
                        </div>

                        <div>
                            <label for="contact-message" class="block text-sm font-semibold mb-1.5">Your Message <span class="text-red-600">*</span></label>
                            <textarea id="contact-message" name="message" rows="5" required
                                      class="w-full rounded-xl border border-[var(--phr-border-strong)] bg-[var(--phr-bg)] px-4 py-3 text-sm">{{ old('message') }}</textarea>
                        </div>

                        <button type="submit" class="phr-btn-primary px-8 py-3.5 text-sm">Send Message</button>
                    </form>
                </div>
            </div>
        </div>

        @if($mapUrl)
            <div class="phr-container mt-14">
                <iframe src="{{ $mapUrl }}" title="Pashupati HR Solution Head Office Location Map"
                        class="h-96 w-full rounded-3xl border border-[var(--phr-border)] shadow-lg"
                        loading="lazy" referrerpolicy="no-referrer-when-downgrade" allowfullscreen></iframe>
            </div>
        @endif
    </section>
</x-layouts.public>
