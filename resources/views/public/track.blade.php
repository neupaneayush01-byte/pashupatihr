@php
    $stages = \App\Models\Candidate::TRACKING_STAGES;
    $stageIndex = $candidate ? array_search($candidate->stage, $stages, true) : false;
    $progress = $candidate ? $candidate->trackingProgress() : 0;
@endphp

<x-layouts.public
    title="Track CV & Application Status | Pashupati HR Solution Pvt. Ltd."
    description="Track your overseas employment application status in real time using your passport number."
    :schemas="$schemas">

    <x-public.page-hero
        title="Track Your Application"
        subtitle="Enter your passport number below to check your real-time recruitment stage and processing progress."
        badge="Applicant Tracker"
        image="images/recp.webp"
        :breadcrumbs="[['name' => 'Track CV']]" />

    <section class="py-16">
        <div class="phr-container max-w-4xl">
            <div class="phr-card p-6 sm:p-10">
                <form method="POST" action="{{ route('track') }}" class="flex flex-col sm:flex-row gap-3 justify-center">
                    @csrf
                    <label for="passport-input" class="sr-only">Passport Number</label>
                    <input id="passport-input" type="text" name="passport" value="{{ old('passport', $passport) }}"
                           placeholder="Enter Passport Number (e.g. 1234)" required
                           class="w-full sm:w-80 rounded-xl border border-[var(--phr-border-strong)] bg-[var(--phr-bg)] px-4 py-3 text-sm focus:border-[var(--phr-primary)]">
                    <button type="submit" class="phr-btn-primary px-8 py-3 text-sm">Track Application</button>
                </form>

                @error('passport')
                    <p class="mt-3 text-center text-sm text-red-600">{{ $message }}</p>
                @enderror

                @if($candidate)
                    <div class="mt-10 border-t border-[var(--phr-border)] pt-8">
                        <div class="flex flex-col sm:flex-row items-center gap-6">
                            @if($candidate->photoUrl())
                                <img src="{{ $candidate->photoUrl() }}" alt="{{ $candidate->full_name }}"
                                     class="h-28 w-28 rounded-full object-cover border-4 border-[var(--phr-primary)] shadow-md">
                            @else
                                <div class="flex h-28 w-28 items-center justify-center rounded-full bg-[var(--phr-primary-soft)] text-3xl font-extrabold text-[var(--phr-primary)]">
                                    {{ strtoupper(substr($candidate->full_name, 0, 1)) }}
                                </div>
                            @endif

                            <div class="text-center sm:text-left space-y-1.5">
                                <h2 class="text-2xl font-extrabold text-[var(--phr-text)]">{{ $candidate->full_name }}</h2>
                                <p class="text-sm text-[var(--phr-text-muted)]">
                                    <strong>Passport No:</strong> {{ $candidate->passport_no }}
                                    @if($candidate->mofa_no)
                                        &bull; <strong>MOFA:</strong> {{ $candidate->mofa_no }}
                                    @endif
                                </p>
                                <p class="text-sm font-medium text-[var(--phr-text-secondary)]">
                                    {{ $candidate->job_title ?: 'Applicant' }}
                                    @if($candidate->country)
                                        &mdash; {{ ucfirst($candidate->country) }}
                                    @endif
                                    @if($candidate->company_name)
                                        ({{ $candidate->company_name }})
                                    @endif
                                </p>
                                <div class="pt-1 flex flex-wrap items-center justify-center sm:justify-start gap-2">
                                    <span class="rounded-full bg-[var(--phr-primary)] px-3.5 py-1 text-xs font-bold text-white">
                                        Stage: {{ $candidate->stage }}
                                    </span>
                                    <span class="rounded-full px-3.5 py-1 text-xs font-bold {{ $candidate->shram_ready === 'Yes' ? 'bg-emerald-100 text-emerald-800' : 'bg-slate-100 text-slate-700' }}">
                                        Shram: {{ $candidate->shram_ready === 'Yes' ? 'Ready' : 'In Progress' }}
                                    </span>
                                </div>
                            </div>
                        </div>

                        <!-- Progress Bar -->
                        <div class="mt-8">
                            <div class="flex items-center justify-between text-sm font-bold mb-2">
                                <span class="text-[var(--phr-primary)]">Processing Progress</span>
                                <span>{{ $progress }}%</span>
                            </div>
                            <div class="h-3 w-full overflow-hidden rounded-full bg-[var(--phr-border)]">
                                <div class="h-full rounded-full bg-gradient-to-r from-[#0B5F16] to-[#22C55E] transition-all duration-500"
                                     style="width: {{ $progress }}%"></div>
                            </div>
                        </div>

                        <!-- Timeline Steps -->
                        <div class="mt-8 grid grid-cols-2 sm:grid-cols-3 md:grid-cols-6 gap-4">
                            @foreach($stages as $idx => $stage)
                                @php($completed = $stageIndex !== false && $idx <= $stageIndex)
                                <div class="text-center">
                                    <div class="mx-auto mb-2 flex h-10 w-10 items-center justify-center rounded-full text-sm font-bold {{ $completed ? 'bg-[var(--phr-primary)] text-white shadow' : 'bg-[var(--phr-border)] text-[var(--phr-text-muted)]' }}">
                                        {{ $completed ? '✓' : $idx + 1 }}
                                    </div>
                                    <p class="text-xs {{ $completed ? 'font-bold text-[var(--phr-primary)]' : 'text-[var(--phr-text-muted)]' }}">
                                        {{ $stage }}
                                    </p>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @elseif($searched)
                    <div class="mt-8 rounded-xl border border-red-200 bg-red-50 p-4 text-center text-sm font-medium text-red-700 dark:border-red-900/50 dark:bg-red-950/40 dark:text-red-300">
                        No candidate record found for passport number "<strong>{{ $passport }}</strong>". Please verify the number or contact our office.
                    </div>
                @endif
            </div>
        </div>
    </section>
</x-layouts.public>
