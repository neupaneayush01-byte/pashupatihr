<x-layouts.admin :title="'Candidate Flight Docs — '.$candidate->full_name">
    <div class="phr-card p-6 sm:p-8 max-w-5xl space-y-6">
        <!-- Candidate Summary Bar + Instant PDF Outputs -->
        <div class="flex flex-wrap items-center justify-between gap-4 border-b border-[var(--phr-border)] pb-5">
            <div class="flex items-center gap-4">
                @if($candidate->photoUrl())
                    <img src="{{ $candidate->photoUrl() }}" alt="{{ $candidate->full_name }}" class="h-16 w-16 rounded-2xl object-cover border-2 border-[var(--phr-primary)]">
                @else
                    <div class="flex h-16 w-16 items-center justify-center rounded-2xl bg-[var(--phr-primary-soft)] text-xl font-extrabold text-[var(--phr-primary)]">
                        {{ strtoupper(substr($candidate->full_name, 0, 1)) }}
                    </div>
                @endif
                <div>
                    <h2 class="text-lg font-extrabold">{{ $candidate->full_name }}</h2>
                    <p class="text-xs text-[var(--phr-text-muted)]">Passport: <strong>{{ $candidate->passport_no }}</strong> &bull; {{ $candidate->country ?: '-' }} &bull; Stage: {{ $candidate->stage }}</p>
                </div>
            </div>

            <div class="flex flex-wrap items-center gap-2">
                <a href="{{ route('admin.candidates.clearance-bundle', $candidate) }}" target="_blank"
                   class="phr-btn-primary px-4 py-2.5 text-xs">
                    Open Dossier PDF
                </a>
                <a href="{{ route('admin.candidates.clearance-bundle', [$candidate, 'autoprint' => 1]) }}" target="_blank"
                   class="phr-btn-accent px-4 py-2.5 text-xs">
                    Print / Save PDF
                </a>
                <a href="{{ route('admin.flight-docs.index') }}" class="rounded-xl border border-[var(--phr-border)] px-4 py-2.5 text-xs font-semibold hover:bg-[var(--phr-bg)]">
                    All Candidates
                </a>
            </div>
        </div>

        <form method="POST" action="{{ route('admin.flight-docs.update', $candidate) }}" enctype="multipart/form-data" class="space-y-6">
            @csrf
            @method('PUT')

            <!-- Core Flight Dates, Shram & Candidate Photo -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                <div>
                    <label for="shram_ready" class="block text-xs font-bold uppercase mb-1.5">Shram Ready</label>
                    <select id="shram_ready" name="shram_ready" required class="w-full rounded-xl border border-[var(--phr-border-strong)] bg-[var(--phr-bg)] px-3 py-2.5 text-sm">
                        <option value="No" @selected(old('shram_ready', $candidate->shram_ready) === 'No')>No (Pending)</option>
                        <option value="Yes" @selected(old('shram_ready', $candidate->shram_ready) === 'Yes')>Yes (Cleared)</option>
                    </select>
                </div>
                <div>
                    <label for="visa_date" class="block text-xs font-bold uppercase mb-1.5">Visa Date</label>
                    <input id="visa_date" type="date" name="visa_date" value="{{ old('visa_date', $candidate->visa_date?->format('Y-m-d')) }}"
                           class="w-full rounded-xl border border-[var(--phr-border-strong)] bg-[var(--phr-bg)] px-3 py-2.5 text-sm">
                </div>
                <div>
                    <label for="deployment_date" class="block text-xs font-bold uppercase mb-1.5">Flight / Deployment Date</label>
                    <input id="deployment_date" type="date" name="deployment_date" value="{{ old('deployment_date', $candidate->deployment_date?->format('Y-m-d')) }}"
                           class="w-full rounded-xl border border-[var(--phr-border-strong)] bg-[var(--phr-bg)] px-3 py-2.5 text-sm">
                </div>
                <div>
                    <label for="photo" class="block text-xs font-bold uppercase mb-1.5">Candidate Photo</label>
                    <input id="photo" type="file" name="photo" accept=".jpg,.jpeg,.png,.webp"
                           class="w-full rounded-xl border border-[var(--phr-border-strong)] bg-[var(--phr-bg)] px-3 py-2 text-xs">
                </div>
            </div>

            <!-- 8 Flight & Clearance Document Upload Slots (Stored & Preserved Until Replaced) -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                @foreach(\App\Models\Candidate::DOSSIER_TYPES as $slot => $label)
                    @php
                        $hasFile = $candidate->hasDossierFile($slot);
                        $meta = $candidate->dossier_files[$slot] ?? null;
                        $isImg = $hasFile && in_array(strtolower((string) ($meta['extension'] ?? '')), ['jpg', 'jpeg', 'png', 'webp'], true);
                        $fileUrl = $hasFile ? route('admin.candidates.dossier.download', [$candidate, $slot]) : null;
                    @endphp
                    <div class="rounded-2xl border border-[var(--phr-border)] bg-[var(--phr-bg)]/60 p-4 space-y-3">
                        <div class="flex items-center justify-between gap-2">
                            <label for="flight_{{ $slot }}" class="text-sm font-bold">{{ $label }}</label>
                            @if($hasFile)
                                <span class="rounded-full bg-emerald-500/15 px-2.5 py-0.5 text-[11px] font-bold text-emerald-700 dark:text-emerald-300">Saved in Dossier</span>
                            @else
                                <span class="rounded-full bg-red-500/10 px-2.5 py-0.5 text-[11px] font-semibold text-red-600">Pending</span>
                            @endif
                        </div>

                        @if($hasFile && $isImg)
                            <div class="flex items-center gap-3 rounded-xl border border-[var(--phr-border)] bg-[var(--phr-surface)] p-2">
                                <img src="{{ $fileUrl }}" alt="{{ $label }}" class="h-16 w-20 rounded-lg object-cover border border-emerald-500/30">
                                <div class="min-w-0 text-xs">
                                    <p class="font-semibold truncate">{{ $meta['original_name'] ?? 'Image' }}</p>
                                    <a href="{{ $fileUrl }}" target="_blank" class="text-[var(--phr-primary)] font-bold hover:underline">Open Full Size</a>
                                </div>
                            </div>
                        @elseif($hasFile)
                            <div class="flex items-center justify-between rounded-xl border border-[var(--phr-border)] bg-[var(--phr-surface)] px-3 py-2 text-xs">
                                <span class="truncate font-semibold">{{ $meta['original_name'] ?? 'PDF Document' }}</span>
                                <a href="{{ $fileUrl }}" target="_blank" class="text-[var(--phr-primary)] font-bold hover:underline shrink-0 ml-2">View File</a>
                            </div>
                        @endif

                        <input id="flight_{{ $slot }}" type="file" name="dossier[{{ $slot }}]" accept=".pdf,.jpg,.jpeg,.png,.webp"
                               class="w-full rounded-lg border border-[var(--phr-border-strong)] bg-[var(--phr-surface)] px-3 py-1.5 text-xs">
                        @error("dossier.{$slot}") <p class="text-xs text-red-600">{{ $message }}</p> @enderror
                    </div>
                @endforeach
            </div>

            <div class="flex items-center justify-between gap-3 border-t border-[var(--phr-border)] pt-4">
                <p class="text-xs text-[var(--phr-text-muted)]">Previously uploaded files stay saved in the database until you choose a replacement file.</p>
                <button type="submit" class="phr-btn-primary px-7 py-2.5 text-sm">Save Flight Docs &amp; Update Dossier</button>
            </div>
        </form>
    </div>
</x-layouts.admin>
