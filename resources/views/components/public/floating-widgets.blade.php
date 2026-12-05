@props(['siteSettings' => []])
@php
    $waNumber = preg_replace('/[^\d]/', '', (string) ($siteSettings['whatsapp_number'] ?? '9779700196777'));
    $waText = urlencode((string) ($siteSettings['whatsapp_prefill'] ?? 'Namaste Pashupati HR Solution! I would like to inquire about recruitment services.'));
    $licenseNo = $siteSettings['license_number'] ?? '1400/074/075';
@endphp

<div class="fixed bottom-3 right-3 sm:bottom-5 sm:right-5 z-40 flex flex-col items-end gap-2 sm:gap-2.5"
     x-data="phrSupportDock(@js(route('chat.ask')), @js($licenseNo))"
     @scroll.window="onScroll()">

    <!-- Dynamically populated only when opened (keeps chat UI & copy out of page source / DOM inspect) -->
    <div x-ref="chatMount" x-show="chatOpen" x-cloak></div>

    <!-- Mobile-Responsive Language Selector Card (English Default) -->
    <div x-show="translateOpen" x-transition.opacity.duration.150ms x-cloak
         class="fixed inset-x-3 bottom-16 sm:static sm:inset-x-auto sm:w-64 rounded-2xl border border-[var(--phr-border)] bg-[var(--phr-surface)] p-3.5 sm:p-4 shadow-2xl text-xs space-y-2.5">
        <div class="flex items-center justify-between gap-2">
            <span class="font-bold text-[var(--phr-primary)]">Language (Default: English)</span>
            <button type="button" @click="translateOpen = false" aria-label="Close language selector" class="rounded-lg p-1 text-[var(--phr-text-muted)] hover:text-[var(--phr-text)]">&times;</button>
        </div>

        <label for="phr-lang-select" class="sr-only">Choose Website Language</label>
        <select id="phr-lang-select"
                x-model="selectedLang"
                @change="applyLanguage($event.target.value)"
                class="w-full rounded-xl border border-[var(--phr-border-strong)] bg-[var(--phr-bg)] px-3 py-2 text-xs font-semibold text-[var(--phr-text)]">
            <option value="en">English (Default)</option>
            <option value="ne">Nepali (नेपाली)</option>
            <option value="ar">Arabic (العربية)</option>
            <option value="hi">Hindi (हिन्दी)</option>
            <option value="ja">Japanese (日本語)</option>
            <option value="ms">Malay (Bahasa Melayu)</option>
            <option value="ko">Korean (한국어)</option>
            <option value="bn">Bengali (বাংলা)</option>
            <option value="ur">Urdu (اردو)</option>
            <option value="tl">Filipino / Tagalog</option>
            <option value="fr">French (Français)</option>
            <option value="es">Spanish (Español)</option>
            <option value="de">German (Deutsch)</option>
            <option value="zh-CN">Chinese (中文)</option>
            <option value="pt">Portuguese (Português)</option>
            <option value="ru">Russian (Русский)</option>
        </select>

        <button type="button"
                @click="applyLanguage('en')"
                class="w-full rounded-xl border border-[var(--phr-border)] py-1.5 text-[11px] font-semibold text-[var(--phr-text-muted)] hover:border-[var(--phr-primary)] hover:text-[var(--phr-primary)] transition">
            Reset to English
        </button>

        <div id="google_translate_element" class="hidden" aria-hidden="true"></div>
    </div>

    <div class="flex flex-col items-end gap-2 sm:gap-2.5">
        <button type="button"
                x-show="showTop"
                x-transition.opacity
                x-cloak
                @click="window.scrollTo({ top: 0, behavior: 'smooth' })"
                aria-label="Scroll back to top"
                title="Back to top"
                class="flex h-10 w-10 sm:h-11 sm:w-11 items-center justify-center rounded-full border border-[var(--phr-border)] bg-[var(--phr-surface)] text-[var(--phr-primary)] shadow-lg hover:bg-[var(--phr-primary)] hover:text-white transition active:scale-95">
            <svg class="h-4 w-4 sm:h-5 sm:w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 15l7-7 7 7"/></svg>
        </button>

        <button type="button"
                @click="toggleTranslate()"
                class="flex h-10 w-10 sm:h-11 sm:w-11 items-center justify-center rounded-full border border-[var(--phr-border)] bg-[var(--phr-surface)] text-[var(--phr-secondary)] shadow-lg hover:border-[var(--phr-secondary)] transition active:scale-95"
                aria-label="Translate page language"
                title="Translate Language">
            <svg class="h-4 w-4 sm:h-5 sm:w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5h12M9 3v2m1.048 9.5A18.022 18.022 0 016.412 9m6.088 9h7M11 21l5-10 5 10M12.751 5C11.783 10.77 8.07 15.61 3 18.129"/></svg>
        </button>

        <button type="button"
                @click="toggleChat()"
                class="flex h-11 w-11 sm:h-12 sm:w-12 items-center justify-center rounded-full bg-gradient-to-br from-[#0B5F16] via-[#0D47A1] to-[#FF7A2F] text-white shadow-xl hover:brightness-110 transition active:scale-95"
                aria-label="Open support chat assistant"
                title="Chat & Help">
            <svg class="h-5 w-5 sm:h-6 sm:w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"/></svg>
        </button>

        <a href="https://wa.me/{{ $waNumber }}?text={{ $waText }}"
           target="_blank" rel="noopener noreferrer"
           aria-label="Chat on WhatsApp"
           title="Chat on WhatsApp"
           class="flex h-11 w-11 sm:h-12 sm:w-12 items-center justify-center rounded-full bg-[#25D366] text-white shadow-xl hover:scale-105 transition active:scale-95">
            <svg class="h-5 w-5 sm:h-6 sm:w-6" fill="currentColor" viewBox="0 0 24 24"><path d="M12.031 2c-5.516 0-9.969 4.453-9.969 9.969 0 1.766.469 3.484 1.344 5l-1.406 5.156 5.281-1.375c1.469.797 3.109 1.219 4.75 1.219 5.516 0 9.969-4.453 9.969-9.969S17.547 2 12.031 2zm5.813 14.125c-.25.703-1.438 1.344-2 1.422-.516.078-1.172.109-1.891-.125-.438-.141-1-.328-1.719-.641-3.016-1.297-4.984-4.344-5.141-4.547-.141-.203-1.219-1.625-1.219-3.094 0-1.469.766-2.188 1.047-2.484.281-.297.609-.375.813-.375.203 0 .406 0 .578.016.188.016.438-.078.688.516.25.609.859 2.094.938 2.25.078.156.125.328.016.531-.094.203-.156.328-.297.5-.156.172-.313.391-.453.516-.156.141-.313.297-.141.594.172.297.781 1.281 1.672 2.078 1.156 1.031 2.125 1.344 2.422 1.484.297.141.469.125.641-.078.172-.203.75-.875.953-1.172.203-.297.406-.25.672-.141.281.094 1.766.828 2.063.984.297.141.5.219.578.344.078.125.078.734-.172 1.438z"/></svg>
        </a>
    </div>
</div>
