@props(['title' => 'Portal Workspace'])
<!DOCTYPE html>
<html lang="en" data-theme="light">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="noindex,nofollow">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title }} | Pashupati HR Portal</title>
    <link rel="icon" type="image/png" href="{{ asset('images/phr-logo-transparent.png') }}">
    <script>
        (function () {
            const saved = localStorage.getItem('phr_theme') || 'light';
            document.documentElement.setAttribute('data-theme', saved);
        })();
    </script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen flex flex-col overflow-x-hidden bg-[var(--phr-bg)] text-[var(--phr-text)] antialiased" x-data="{ sidebarOpen: false }">
    @php
        $authUser = auth()->user();
        $canCandidates = $authUser->hasPermission('candidates');
        $canDeployments = $authUser->hasPermission('deployment_records');
        $canJobDemands = $authUser->hasPermission('job_demands') || $authUser->hasPermission('cms_customizer');
        $canEnquiries = $authUser->hasPermission('enquiries') || $authUser->hasPermission('cms_customizer');
        $canCms = $authUser->hasPermission('cms_customizer');
        $canUsers = $authUser->hasPermission('users') || $authUser->hasPermission('create_staff_roles') || $authUser->hasPermission('create_agents_only');
        $canPayroll = $authUser->hasPermission('payroll');
        $canRent = $authUser->hasPermission('rent');
        $creditUrl = \App\Models\SiteSetting::getValue('footer_credit_url', 'https://ayushneupane13.com.np/');
    @endphp

    <!-- Top Portal Bar (Transparent Logo + Logged-in Profile Beside Logo + Quick Actions) -->
    <header class="sticky top-0 z-40 border-b border-slate-800 bg-slate-950 text-slate-100 shadow-sm">
        <div class="flex min-h-16 flex-wrap items-center justify-between gap-3 px-4 py-2 sm:px-6">
            <div class="flex items-center gap-3 sm:gap-5">
                <button type="button" @click="sidebarOpen = !sidebarOpen" class="lg:hidden rounded-lg border border-slate-700 p-2 text-slate-300 hover:bg-slate-800 hover:text-white" aria-label="Toggle sidebar">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
                </button>

                <!-- Transparent Brand Logo -->
                <a href="{{ $authUser->dashboardRoute() }}" class="flex items-center gap-2 shrink-0">
                    <img src="{{ asset('images/phr-logo-transparent.png') }}" alt="Pashupati HR Solution" class="h-9 w-auto object-contain">
                </a>

                <div class="hidden sm:block h-7 w-px bg-slate-800"></div>

                <!-- Logged-in Profile Beside Logo -->
                <a href="{{ route('portal.profile.edit') }}" class="flex items-center gap-2.5 rounded-xl border border-slate-800 bg-slate-900/80 px-3 py-1.5 hover:border-emerald-500/60 transition" title="Manage My Profile & Password">
                    @if($authUser->photoUrl())
                        <img src="{{ $authUser->photoUrl() }}" alt="{{ $authUser->name }}" class="h-8 w-8 rounded-full object-cover border border-emerald-500 shrink-0">
                    @else
                        <div class="flex h-8 w-8 items-center justify-center rounded-full bg-[var(--phr-primary)] text-xs font-bold text-white shrink-0">
                            {{ strtoupper(substr($authUser->name, 0, 1)) }}
                        </div>
                    @endif
                    <div class="min-w-0 leading-tight">
                        <p class="truncate text-xs sm:text-sm font-semibold text-white max-w-[140px] sm:max-w-[200px]">{{ $authUser->name }}</p>
                        <p class="truncate text-[11px] text-emerald-400">
                            {{ $authUser->displayRole() }}
                        </p>
                    </div>
                </a>
            </div>

            <!-- Page Title & Top Header Actions -->
            <div class="flex items-center gap-2 sm:gap-3">
                <span class="hidden xl:inline-block text-sm font-semibold text-slate-300 mr-2">{{ $title }}</span>

                <a href="{{ route('portal.profile.edit') }}" class="rounded-lg border border-slate-700 bg-slate-900 px-3 py-1.5 text-xs font-medium text-slate-200 hover:bg-slate-800 transition">
                    My Profile
                </a>

                <a href="{{ route('home') }}" class="rounded-lg bg-slate-800 px-3 py-1.5 text-xs font-medium text-slate-200 hover:bg-slate-700 transition">
                    Public Site
                </a>

                <button type="button" @click="$store.theme.toggle()"
                        class="rounded-lg border border-slate-700 bg-slate-900 p-1.5 text-sm hover:bg-slate-800 transition"
                        aria-label="Toggle theme">
                    <span x-text="$store.theme.current === 'dark' ? '☀️' : '🌙'"></span>
                </button>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="rounded-lg bg-red-600/20 px-3 py-1.5 text-xs font-semibold text-red-300 hover:bg-red-600/35 transition">
                        Logout
                    </button>
                </form>
            </div>
        </div>
    </header>

    <div class="flex flex-1 min-h-0">
        <!-- Mobile Sidebar Backdrop -->
        <div x-show="sidebarOpen" x-transition.opacity x-cloak @click="sidebarOpen = false"
             class="fixed inset-0 z-30 bg-slate-950/60 lg:hidden"></div>

        <!-- Sidebar Navigation (No Bottom Profile Card) -->
        <aside :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'"
               class="fixed inset-y-0 left-0 z-30 mt-16 lg:mt-0 w-68 shrink-0 bg-slate-950 text-slate-200 transition-transform duration-200 lg:static lg:translate-x-0 flex flex-col border-r border-slate-800">
            <nav class="flex-1 overflow-y-auto px-3 py-5 space-y-1 text-sm" aria-label="Portal Sidebar">
                <p class="px-3 pb-1 text-xs font-semibold uppercase tracking-wider text-slate-500">Overview</p>
                @if($authUser->isAdmin())
                    <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3 rounded-xl px-3 py-2.5 font-medium {{ request()->routeIs('admin.dashboard') ? 'bg-[var(--phr-primary)] text-white' : 'hover:bg-slate-800/80' }}">
                        Dashboard
                    </a>
                @elseif($authUser->isStaff())
                    <a href="{{ route('staff.dashboard') }}" class="flex items-center gap-3 rounded-xl px-3 py-2.5 font-medium {{ request()->routeIs('staff.dashboard') ? 'bg-[var(--phr-primary)] text-white' : 'hover:bg-slate-800/80' }}">
                        Staff Dashboard
                    </a>
                @else
                    <a href="{{ route('agent.dashboard') }}" class="flex items-center gap-3 rounded-xl px-3 py-2.5 font-medium {{ request()->routeIs('agent.dashboard') ? 'bg-[var(--phr-primary)] text-white' : 'hover:bg-slate-800/80' }}">
                        Agent Dashboard
                    </a>
                @endif

                <a href="{{ route('portal.profile.edit') }}" class="flex items-center gap-3 rounded-xl px-3 py-2.5 font-medium {{ request()->routeIs('portal.profile.*') ? 'bg-[var(--phr-primary)] text-white' : 'hover:bg-slate-800/80' }}">
                    Profile & Security
                </a>

                @if($canCandidates || $canDeployments || $canJobDemands || $canEnquiries || $canCms)
                    <p class="px-3 pt-4 pb-1 text-xs font-semibold uppercase tracking-wider text-slate-500">Recruitment</p>
                @endif

                @if($canCandidates)
                    <a href="{{ route('admin.candidates.index') }}" class="flex items-center gap-3 rounded-xl px-3 py-2.5 font-medium {{ request()->routeIs('admin.candidates.*') ? 'bg-[var(--phr-primary)] text-white' : 'hover:bg-slate-800/80' }}">
                        Candidates Ledger
                    </a>
                    <a href="{{ route('admin.flight-docs.index') }}" class="flex items-center gap-3 rounded-xl px-3 py-2.5 font-medium {{ request()->routeIs('admin.flight-docs.*') ? 'bg-[var(--phr-primary)] text-white' : 'hover:bg-slate-800/80' }}">
                        Candidate Flight Docs
                    </a>
                @endif

                @if($canDeployments)
                    <a href="{{ route('admin.deployments.index') }}" class="flex items-center gap-3 rounded-xl px-3 py-2.5 font-medium {{ request()->routeIs('admin.deployments.*') ? 'bg-[var(--phr-primary)] text-white' : 'hover:bg-slate-800/80' }}">
                        Deployments
                    </a>
                @endif

                @if($canJobDemands)
                    <a href="{{ route('admin.vacancies.index') }}" class="flex items-center gap-3 rounded-xl px-3 py-2.5 font-medium {{ request()->routeIs('admin.vacancies.*') ? 'bg-[var(--phr-primary)] text-white' : 'hover:bg-slate-800/80' }}">
                        Job Demands
                    </a>
                @endif

                @if($canEnquiries)
                    <a href="{{ route('admin.contacts.index') }}" class="flex items-center gap-3 rounded-xl px-3 py-2.5 font-medium {{ request()->routeIs('admin.contacts.*') ? 'bg-[var(--phr-primary)] text-white' : 'hover:bg-slate-800/80' }}">
                        Enquiries
                    </a>
                @endif

                @if($canCms)
                    <p class="px-3 pt-4 pb-1 text-xs font-semibold uppercase tracking-wider text-slate-500">CMS & Website Customizer</p>
                    <a href="{{ route('admin.settings.index') }}" class="flex items-center gap-3 rounded-xl px-3 py-2.5 font-medium {{ request()->routeIs('admin.settings.*') ? 'bg-[var(--phr-primary)] text-white' : 'hover:bg-slate-800/80' }}">
                        Theme, Hero & Customizer
                    </a>
                    <a href="{{ route('admin.pages.index') }}" class="flex items-center gap-3 rounded-xl px-3 py-2.5 font-medium {{ request()->routeIs('admin.pages.*') ? 'bg-[var(--phr-primary)] text-white' : 'hover:bg-slate-800/80' }}">
                        Pages & SEO
                    </a>
                    <a href="{{ route('admin.services.index') }}" class="flex items-center gap-3 rounded-xl px-3 py-2.5 font-medium {{ request()->routeIs('admin.services.*') ? 'bg-[var(--phr-primary)] text-white' : 'hover:bg-slate-800/80' }}">
                        Services
                    </a>
                    <a href="{{ route('admin.countries.index') }}" class="flex items-center gap-3 rounded-xl px-3 py-2.5 font-medium {{ request()->routeIs('admin.countries.*') ? 'bg-[var(--phr-primary)] text-white' : 'hover:bg-slate-800/80' }}">
                        Countries & Flags
                    </a>
                    <a href="{{ route('admin.sectors.index') }}" class="flex items-center gap-3 rounded-xl px-3 py-2.5 font-medium {{ request()->routeIs('admin.sectors.*') ? 'bg-[var(--phr-primary)] text-white' : 'hover:bg-slate-800/80' }}">
                        Industry Sectors
                    </a>
                    <a href="{{ route('admin.leadership.index') }}" class="flex items-center gap-3 rounded-xl px-3 py-2.5 font-medium {{ request()->routeIs('admin.leadership.*') ? 'bg-[var(--phr-primary)] text-white' : 'hover:bg-slate-800/80' }}">
                        Management Team
                    </a>
                    <a href="{{ route('admin.gallery.index') }}" class="flex items-center gap-3 rounded-xl px-3 py-2.5 font-medium {{ request()->routeIs('admin.gallery.*') ? 'bg-[var(--phr-primary)] text-white' : 'hover:bg-slate-800/80' }}">
                        Gallery
                    </a>
                    <a href="{{ route('admin.documents.index') }}" class="flex items-center gap-3 rounded-xl px-3 py-2.5 font-medium {{ request()->routeIs('admin.documents.*') ? 'bg-[var(--phr-primary)] text-white' : 'hover:bg-slate-800/80' }}">
                        Documents & Brochures
                    </a>
                @endif

                @if($authUser->isOwner() || $canUsers || $canPayroll || $canRent || $authUser->isAdmin())
                    <p class="px-3 pt-4 pb-1 text-xs font-semibold uppercase tracking-wider text-slate-500">Administration</p>
                @endif

                @if($authUser->isOwner())
                    <a href="{{ route('portal.permissions.index') }}" class="flex items-center gap-3 rounded-xl px-3 py-2.5 font-medium {{ request()->routeIs('portal.permissions.*') ? 'bg-[var(--phr-primary)] text-white' : 'hover:bg-slate-800/80' }}">
                        Permissions Manager
                    </a>
                @endif

                @if($canUsers)
                    <a href="{{ route('admin.users.index') }}" class="flex items-center gap-3 rounded-xl px-3 py-2.5 font-medium {{ request()->routeIs('admin.users.*') ? 'bg-[var(--phr-primary)] text-white' : 'hover:bg-slate-800/80' }}">
                        Users & Agents
                    </a>
                @endif

                @if($canPayroll)
                    <a href="{{ route('admin.payroll.index') }}" class="flex items-center gap-3 rounded-xl px-3 py-2.5 font-medium {{ request()->routeIs('admin.payroll.*') ? 'bg-[var(--phr-primary)] text-white' : 'hover:bg-slate-800/80' }}">
                        Staff Payroll
                    </a>
                @endif

                @if($canRent)
                    <a href="{{ route('admin.rent.index') }}" class="flex items-center gap-3 rounded-xl px-3 py-2.5 font-medium {{ request()->routeIs('admin.rent.*') ? 'bg-[var(--phr-primary)] text-white' : 'hover:bg-slate-800/80' }}">
                        Office Rent
                    </a>
                @endif

                @if($authUser->isAdmin())
                    <a href="{{ route('admin.activity.index') }}" class="flex items-center gap-3 rounded-xl px-3 py-2.5 font-medium {{ request()->routeIs('admin.activity.*') ? 'bg-[var(--phr-primary)] text-white' : 'hover:bg-slate-800/80' }}">
                        Activity Logs
                    </a>
                @endif
            </nav>
        </aside>

        <!-- Main Workspace -->
        <div class="flex-1 flex flex-col min-w-0">
            <div class="border-b border-[var(--phr-border)] bg-[var(--phr-surface)] px-4 py-3 sm:px-8 flex items-center justify-between">
                <h1 class="text-lg sm:text-xl font-bold text-[var(--phr-primary)] truncate">{{ $title }}</h1>
                <span class="text-xs text-[var(--phr-muted)] hidden sm:inline">{{ now()->format('d M Y') }}</span>
            </div>

            <main class="flex-1 p-4 sm:p-8">
                <x-admin.flash />
                {{ $slot }}
            </main>

            <footer class="border-t border-[var(--phr-border)] bg-slate-950 px-4 py-4 text-center text-xs text-slate-300">
                <p>
                    &copy; {{ date('Y') }} Pashupati HR Solution Pvt. Ltd. All rights reserved. |
                    Developed By
                    <a href="{{ $creditUrl }}" target="_blank" rel="noopener noreferrer" class="font-bold text-emerald-400 hover:text-emerald-300 hover:underline">Ayush Neupane</a>
                    CAO.
                </p>
            </footer>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const CHUNK_SIZE = 750 * 1024;
            const CHUNK_THRESHOLD = 512 * 1024;
            const endpoint = @json(route('portal.upload-chunk'));
            const csrf = document.querySelector('meta[name="csrf-token"]')?.content || '';

            const toStagedName = (name) => {
                const match = name.match(/^([^\[]+)(.*)$/);
                return match ? `staged_files[${match[1]}]${match[2]}` : `staged_files[${name}]`;
            };

            const genUuid = () => (crypto.randomUUID ? crypto.randomUUID() : 'xxxxxxxx-xxxx-4xxx-yxxx-xxxxxxxxxxxx'.replace(/[xy]/g, (c) => {
                const r = Math.random() * 16 | 0;
                return (c === 'x' ? r : (r & 0x3 | 0x8)).toString(16);
            }));

            document.querySelectorAll('form[enctype="multipart/form-data"]').forEach((form) => {
                form.addEventListener('submit', async (e) => {
                    if (form.dataset.chunkedDone === '1') return;

                    const inputs = Array.from(form.querySelectorAll('input[type="file"]'))
                        .filter((inp) => inp.files && inp.files.length > 0 && inp.files[0].size >= CHUNK_THRESHOLD);

                    if (!inputs.length) return;

                    e.preventDefault();
                    const submitBtn = form.querySelector('button[type="submit"]');
                    const origText = submitBtn ? submitBtn.textContent : '';
                    if (submitBtn) {
                        submitBtn.disabled = true;
                    }

                    try {
                        for (let i = 0; i < inputs.length; i++) {
                            const input = inputs[i];
                            const file = input.files[0];
                            const totalChunks = Math.ceil(file.size / CHUNK_SIZE);
                            const uploadId = genUuid();
                            let token = '';

                            for (let idx = 0; idx < totalChunks; idx++) {
                                if (submitBtn) {
                                    const pct = Math.round(((idx + 1) / totalChunks) * 100);
                                    submitBtn.textContent = `Uploading file ${i + 1}/${inputs.length} (${pct}%)...`;
                                }
                                const start = idx * CHUNK_SIZE;
                                const slice = file.slice(start, Math.min(file.size, start + CHUNK_SIZE));
                                const fd = new FormData();
                                fd.append('upload_id', uploadId);
                                fd.append('chunk_index', String(idx));
                                fd.append('total_chunks', String(totalChunks));
                                fd.append('original_name', file.name);
                                fd.append('chunk', slice, file.name);

                                const res = await fetch(endpoint, {
                                    method: 'POST',
                                    headers: { 'X-CSRF-TOKEN': csrf, 'Accept': 'application/json' },
                                    body: fd,
                                });

                                if (!res.ok) {
                                    throw new Error('Chunk upload failed.');
                                }
                                const data = await res.json();
                                if (data.token) token = data.token;
                            }

                            if (token) {
                                const hidden = document.createElement('input');
                                hidden.type = 'hidden';
                                hidden.name = toStagedName(input.name);
                                hidden.value = token;
                                form.appendChild(hidden);
                                input.removeAttribute('required');
                                input.value = '';
                            }
                        }

                        form.dataset.chunkedDone = '1';
                        if (submitBtn) submitBtn.textContent = 'Saving...';
                        form.submit();
                    } catch (err) {
                        if (submitBtn) {
                            submitBtn.disabled = false;
                            submitBtn.textContent = origText;
                        }
                        alert('File upload failed while transferring chunks. Please check your connection and try again.');
                    }
                });
            });
        });
    </script>
</body>
</html>
