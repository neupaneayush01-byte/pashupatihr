import Alpine from 'alpinejs';

window.Alpine = Alpine;

document.addEventListener('alpine:init', () => {
    Alpine.store('theme', {
        current: localStorage.getItem('phr_theme') || 'light',
        init() {
            this.apply();
        },
        toggle() {
            this.current = this.current === 'dark' ? 'light' : 'dark';
            localStorage.setItem('phr_theme', this.current);
            this.apply();
        },
        apply() {
            document.documentElement.setAttribute('data-theme', this.current);
            document.body.setAttribute('data-theme', this.current);
        },
    });

    // Public floating dock (scroll-to-top, Google Translate wrapper, and dynamically mounted live chat)
    Alpine.data('phrSupportDock', (endpoint, licenseNo) => ({
        chatOpen: false,
        translateOpen: false,
        showTop: false,
        loading: false,
        initialized: false,
        selectedLang: localStorage.getItem('phr_lang_selected') || 'en',
        prompts: [],
        messages: [],
        init() {
            const saved = localStorage.getItem('phr_lang_selected');
            if (saved && saved !== 'en') {
                this.ensureGoogleTranslate();
            } else {
                document.cookie = 'googtrans=; expires=Thu, 01 Jan 1970 00:00:00 UTC; path=/;';
            }
        },
        onScroll() {
            this.showTop = window.scrollY > 280;
        },
        ensureGoogleTranslate() {
            if (document.getElementById('phr-gt-script') || (window.google && window.google.translate)) {
                return;
            }
            window.googleTranslateElementInit = () => {
                if (window.google && window.google.translate) {
                    new window.google.translate.TranslateElement({
                        pageLanguage: 'en',
                        autoDisplay: false,
                    }, 'google_translate_element');
                }
            };
            const script = document.createElement('script');
            script.id = 'phr-gt-script';
            script.src = 'https://translate.google.com/translate_a/element.js?cb=googleTranslateElementInit&hl=en';
            script.async = true;
            document.body.appendChild(script);
        },
        toggleTranslate() {
            this.translateOpen = !this.translateOpen;
            if (this.translateOpen) {
                this.closeChat();
                this.ensureGoogleTranslate();
            }
        },
        applyLanguage(code) {
            this.selectedLang = code || 'en';
            if (!code || code === 'en') {
                localStorage.removeItem('phr_lang_selected');
                document.cookie = 'googtrans=; expires=Thu, 01 Jan 1970 00:00:00 UTC; path=/;';
                document.cookie = 'googtrans=/en/en; path=/;';
                const combo = document.querySelector('.goog-te-combo');
                if (combo) {
                    combo.value = 'en';
                    combo.dispatchEvent(new Event('change'));
                } else {
                    window.location.reload();
                }
                return;
            }
            localStorage.setItem('phr_lang_selected', code);
            document.cookie = `googtrans=/en/${code}; path=/;`;
            this.ensureGoogleTranslate();
            const tryApply = (attempts = 0) => {
                const combo = document.querySelector('.goog-te-combo');
                if (combo) {
                    combo.value = code;
                    combo.dispatchEvent(new Event('change'));
                } else if (attempts < 15) {
                    setTimeout(() => tryApply(attempts + 1), 200);
                } else {
                    window.location.reload();
                }
            };
            tryApply();
        },
        async toggleChat() {
            this.translateOpen = false;
            if (this.chatOpen) {
                this.closeChat();
                return;
            }
            this.chatOpen = true;
            this.renderChatShell();
            if (!this.initialized) {
                this.initialized = true;
                await this.fetchServer({ init: true });
            } else {
                this.renderChatMessages();
            }
        },
        closeChat() {
            this.chatOpen = false;
            if (this.$refs.chatMount) {
                this.$refs.chatMount.replaceChildren();
            }
        },
        renderChatShell() {
            const mount = this.$refs.chatMount;
            if (!mount || mount.childElementCount > 0) return;

            const card = document.createElement('div');
            card.className = 'fixed inset-x-3 bottom-16 sm:static sm:inset-x-auto sm:w-[370px] sm:max-w-[calc(100vw-2.5rem)] max-h-[calc(100dvh-5.5rem)] flex flex-col rounded-2xl border border-[var(--phr-border)] bg-[var(--phr-surface)] text-[var(--phr-text)] shadow-2xl overflow-hidden';

            const header = document.createElement('div');
            header.className = 'bg-gradient-to-r from-[#0B5F16] via-[#0D47A1] to-[#FF7A2F] px-3.5 py-2.5 sm:px-4 sm:py-3 text-white flex items-center justify-between gap-2 shrink-0';
            const titleWrap = document.createElement('div');
            titleWrap.className = 'min-w-0';
            const h3 = document.createElement('h3');
            h3.className = 'text-xs sm:text-sm font-bold truncate';
            h3.textContent = 'Pashupati HR Support Desk';
            const sub = document.createElement('p');
            sub.className = 'text-[10px] sm:text-[11px] text-emerald-100 truncate';
            sub.textContent = `Gov. Lic. No: ${licenseNo}`;
            titleWrap.append(h3, sub);

            const closeBtn = document.createElement('button');
            closeBtn.type = 'button';
            closeBtn.setAttribute('aria-label', 'Close support chat');
            closeBtn.className = 'rounded-lg p-1.5 hover:bg-white/20 shrink-0';
            closeBtn.innerHTML = '<svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>';
            closeBtn.addEventListener('click', () => this.closeChat());
            header.append(titleWrap, closeBtn);

            const promptsBar = document.createElement('div');
            promptsBar.dataset.role = 'prompts';
            promptsBar.className = 'border-b border-[var(--phr-border)] bg-[var(--phr-bg)] px-3 py-2 flex flex-wrap gap-1.5 text-[11px] shrink-0';

            const scrollBox = document.createElement('div');
            scrollBox.dataset.role = 'scroll';
            scrollBox.className = 'p-3 sm:p-3.5 space-y-2.5 flex-1 min-h-0 h-56 sm:h-64 overflow-y-auto text-xs bg-[var(--phr-bg)]/40';

            const form = document.createElement('form');
            form.className = 'border-t border-[var(--phr-border)] bg-[var(--phr-surface)] p-2.5 flex items-center gap-2 shrink-0';
            const input = document.createElement('input');
            input.type = 'text';
            input.placeholder = 'Ask about demands, phones, tracking...';
            input.className = 'min-w-0 flex-1 rounded-xl border border-[var(--phr-border-strong)] bg-[var(--phr-bg)] px-3 py-2 text-xs focus:outline-none';
            const sendBtn = document.createElement('button');
            sendBtn.type = 'submit';
            sendBtn.className = 'phr-btn-primary px-3 sm:px-3.5 py-2 text-xs rounded-xl shrink-0';
            sendBtn.textContent = 'Send';
            form.append(input, sendBtn);
            form.addEventListener('submit', async (ev) => {
                ev.preventDefault();
                const q = input.value.trim();
                if (!q || this.loading) return;
                input.value = '';
                await this.ask(q);
            });

            card.append(header, promptsBar, scrollBox, form);
            mount.appendChild(card);
        },
        renderChatMessages() {
            const mount = this.$refs.chatMount;
            if (!mount) return;
            const promptsBar = mount.querySelector('[data-role="prompts"]');
            const scrollBox = mount.querySelector('[data-role="scroll"]');
            if (!promptsBar || !scrollBox) return;

            if (promptsBar.childElementCount === 0 && this.prompts.length) {
                this.prompts.forEach((p) => {
                    const btn = document.createElement('button');
                    btn.type = 'button';
                    btn.className = 'rounded-full bg-[var(--phr-surface)] border border-[var(--phr-border)] px-2.5 py-1 font-semibold hover:border-[var(--phr-primary)]';
                    btn.textContent = p.label;
                    btn.addEventListener('click', () => this.ask(p.query));
                    promptsBar.appendChild(btn);
                });
            }

            scrollBox.replaceChildren();
            this.messages.forEach((msg) => {
                const row = document.createElement('div');
                row.className = msg.sender === 'user' ? 'flex justify-end' : 'flex justify-start';

                const bubble = document.createElement('div');
                bubble.className = msg.sender === 'user'
                    ? 'bg-[var(--phr-primary)] text-white rounded-2xl rounded-br-sm max-w-[85%] px-3 py-2 shadow-xs'
                    : 'bg-[var(--phr-surface)] border border-[var(--phr-border)] text-[var(--phr-text)] rounded-2xl rounded-bl-sm max-w-[92%] px-3 py-2 shadow-xs';

                const p = document.createElement('p');
                p.className = 'whitespace-pre-line leading-relaxed break-words';
                p.textContent = msg.text;
                bubble.appendChild(p);

                if (Array.isArray(msg.links) && msg.links.length) {
                    const linkWrap = document.createElement('div');
                    linkWrap.className = 'mt-2 flex flex-wrap gap-1.5';
                    msg.links.forEach((lnk) => {
                        const a = document.createElement('a');
                        a.href = lnk.url;
                        a.className = 'inline-block rounded-full bg-emerald-500/15 px-2.5 py-1 text-[11px] font-bold text-[var(--phr-primary)] hover:bg-emerald-500/25';
                        a.textContent = lnk.label;
                        linkWrap.appendChild(a);
                    });
                    bubble.appendChild(linkWrap);
                }
                row.appendChild(bubble);
                scrollBox.appendChild(row);
            });
            scrollBox.scrollTop = scrollBox.scrollHeight;
        },
        async ask(query) {
            const q = String(query || '').trim();
            if (!q || this.loading) return;
            this.messages.push({ sender: 'user', text: q, links: [] });
            this.renderChatMessages();
            await this.fetchServer({ message: q });
        },
        async fetchServer(payloadBody) {
            this.loading = true;
            try {
                const token = document.querySelector('meta[name=csrf-token]')?.content || '';
                const res = await fetch(endpoint, {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': token },
                    body: JSON.stringify(payloadBody),
                });
                const payload = await res.json();
                if (Array.isArray(payload.prompts) && !this.prompts.length) {
                    this.prompts = payload.prompts;
                }
                this.messages.push({ sender: 'bot', text: payload.reply || 'How can we help you today?', links: payload.links || [] });
            } catch {
                this.messages.push({ sender: 'bot', text: 'Please try again or contact us directly on WhatsApp.', links: [] });
            } finally {
                this.loading = false;
                this.renderChatMessages();
            }
        },
    }));
});

Alpine.start();

// Subtle scroll reveal & counter animation
document.addEventListener('DOMContentLoaded', () => {
    const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    let pendingReveals = Array.from(document.querySelectorAll('.reveal-on-scroll'));
    let revealRaf = false;

    const revealVisibleNow = () => {
        revealRaf = false;
        if (!pendingReveals.length) return;
        const vh = window.innerHeight || 800;
        const ready = pendingReveals.filter((el) => el.getBoundingClientRect().top <= vh + 120);
        if (ready.length) {
            ready.forEach((el) => el.classList.add('is-visible'));
            pendingReveals = pendingReveals.filter((el) => !ready.includes(el));
        }
        if (!pendingReveals.length) {
            window.removeEventListener('scroll', onScrollReveal);
        }
    };

    const onScrollReveal = () => {
        if (revealRaf) return;
        revealRaf = true;
        requestAnimationFrame(revealVisibleNow);
    };

    if (prefersReducedMotion || !('IntersectionObserver' in window)) {
        pendingReveals.forEach((el) => el.classList.add('is-visible'));
    } else {
        const observer = new IntersectionObserver(
            (entries) => {
                entries.forEach((entry) => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('is-visible');
                        observer.unobserve(entry.target);
                        pendingReveals = pendingReveals.filter((n) => n !== entry.target);
                    }
                });
            },
            { threshold: 0.01, rootMargin: '0px 0px 80px 0px' }
        );
        pendingReveals.forEach((el) => observer.observe(el));
        revealVisibleNow();
        window.addEventListener('scroll', onScrollReveal, { passive: true });
    }

    // Animated counters
    const counters = document.querySelectorAll('[data-counter-target]');
    const animateCounter = (el) => {
        const target = parseInt(el.dataset.counterTarget || '0', 10);
        const suffix = el.dataset.counterSuffix || '';
        if (prefersReducedMotion || target <= 0) {
            el.textContent = target.toLocaleString() + suffix;
            return;
        }
        const duration = 1100;
        const start = performance.now();
        const step = (now) => {
            const progress = Math.min((now - start) / duration, 1);
            const eased = 1 - Math.pow(1 - progress, 3);
            const current = Math.round(eased * target);
            el.textContent = current.toLocaleString() + suffix;
            if (progress < 1) {
                requestAnimationFrame(step);
            }
        };
        requestAnimationFrame(step);
    };

    if ('IntersectionObserver' in window && counters.length) {
        const counterObs = new IntersectionObserver(
            (entries) => {
                entries.forEach((entry) => {
                    if (entry.isIntersecting) {
                        animateCounter(entry.target);
                        counterObs.unobserve(entry.target);
                    }
                });
            },
            { threshold: 0.3 }
        );
        counters.forEach((el) => counterObs.observe(el));
    } else {
        counters.forEach(animateCounter);
    }
});
