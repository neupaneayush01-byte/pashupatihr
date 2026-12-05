<x-layouts.admin :title="$candidate->exists ? 'Edit Candidate' : 'Register Candidate'">
    <div class="phr-card p-6 sm:p-8 max-w-5xl">

        <form method="POST"
              action="{{ $candidate->exists ? route('admin.candidates.update', $candidate) : route('admin.candidates.store') }}"
              enctype="multipart/form-data"
              class="space-y-8">
            @csrf
            @if($candidate->exists)
                @method('PUT')
            @endif

            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                <div>
                    <label for="user_id" class="block text-sm font-semibold mb-1.5">Assigned Agent *</label>
                    <select id="user_id" name="user_id" required class="w-full rounded-xl border border-[var(--phr-border-strong)] bg-[var(--phr-bg)] px-3.5 py-2.5 text-sm">
                        <option value="">Select Agent</option>
                        @foreach($agents as $agent)
                            <option value="{{ $agent->id }}" @selected(old('user_id', $candidate->user_id) == $agent->id)>{{ $agent->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="full_name" class="block text-sm font-semibold mb-1.5">Full Name *</label>
                    <input id="full_name" type="text" name="full_name" value="{{ old('full_name', $candidate->full_name) }}" required
                           class="w-full rounded-xl border border-[var(--phr-border-strong)] bg-[var(--phr-bg)] px-3.5 py-2.5 text-sm">
                </div>

                <div>
                    <label for="passport_no" class="block text-sm font-semibold mb-1.5">Passport Number *</label>
                    <input id="passport_no" type="text" name="passport_no" value="{{ old('passport_no', $candidate->passport_no) }}" required
                           class="w-full rounded-xl border border-[var(--phr-border-strong)] bg-[var(--phr-bg)] px-3.5 py-2.5 text-sm">
                </div>

                <div>
                    <label for="mofa_no" class="block text-sm font-semibold mb-1.5">MOFA No (E-XXXX)</label>
                    <input id="mofa_no" type="text" name="mofa_no" value="{{ old('mofa_no', $candidate->mofa_no) }}"
                           class="w-full rounded-xl border border-[var(--phr-border-strong)] bg-[var(--phr-bg)] px-3.5 py-2.5 text-sm">
                </div>

                <div>
                    <label for="job_title" class="block text-sm font-semibold mb-1.5">Job Title</label>
                    <input id="job_title" type="text" name="job_title" value="{{ old('job_title', $candidate->job_title) }}"
                           class="w-full rounded-xl border border-[var(--phr-border-strong)] bg-[var(--phr-bg)] px-3.5 py-2.5 text-sm">
                </div>

                <div>
                    <label for="country" class="block text-sm font-semibold mb-1.5">Country</label>
                    <input id="country" type="text" name="country" value="{{ old('country', $candidate->country) }}"
                           class="w-full rounded-xl border border-[var(--phr-border-strong)] bg-[var(--phr-bg)] px-3.5 py-2.5 text-sm">
                </div>

                <div>
                    <label for="company_name" class="block text-sm font-semibold mb-1.5">Employer Company</label>
                    <input id="company_name" type="text" name="company_name" value="{{ old('company_name', $candidate->company_name) }}"
                           class="w-full rounded-xl border border-[var(--phr-border-strong)] bg-[var(--phr-bg)] px-3.5 py-2.5 text-sm">
                </div>

                <div>
                    <label for="stage" class="block text-sm font-semibold mb-1.5">Stage *</label>
                    <select id="stage" name="stage" required class="w-full rounded-xl border border-[var(--phr-border-strong)] bg-[var(--phr-bg)] px-3.5 py-2.5 text-sm">
                        @foreach(\App\Models\Candidate::STAGES as $s)
                            <option value="{{ $s }}" @selected(old('stage', $candidate->stage) === $s)>{{ $s }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="shram_ready" class="block text-sm font-semibold mb-1.5">Shram Ready *</label>
                    <select id="shram_ready" name="shram_ready" required class="w-full rounded-xl border border-[var(--phr-border-strong)] bg-[var(--phr-bg)] px-3.5 py-2.5 text-sm">
                        <option value="No" @selected(old('shram_ready', $candidate->shram_ready) === 'No')>No</option>
                        <option value="Yes" @selected(old('shram_ready', $candidate->shram_ready) === 'Yes')>Yes</option>
                    </select>
                </div>

                <div>
                    <label for="visa_date" class="block text-sm font-semibold mb-1.5">Visa Date</label>
                    <input id="visa_date" type="date" name="visa_date" value="{{ old('visa_date', $candidate->visa_date?->format('Y-m-d')) }}"
                           class="w-full rounded-xl border border-[var(--phr-border-strong)] bg-[var(--phr-bg)] px-3.5 py-2.5 text-sm">
                </div>

                <div>
                    <label for="deployment_date" class="block text-sm font-semibold mb-1.5">Deployment Date</label>
                    <input id="deployment_date" type="date" name="deployment_date" value="{{ old('deployment_date', $candidate->deployment_date?->format('Y-m-d')) }}"
                           class="w-full rounded-xl border border-[var(--phr-border-strong)] bg-[var(--phr-bg)] px-3.5 py-2.5 text-sm">
                </div>

                <div>
                    <label for="photo" class="block text-sm font-semibold mb-1.5">Photo (JPG, PNG, WebP max 15MB)</label>
                    @if($candidate->exists && $candidate->photoUrl())
                        <div class="mb-2 flex items-center gap-3 rounded-xl border border-[var(--phr-border)] bg-[var(--phr-bg)] p-2">
                            <img src="{{ $candidate->photoUrl() }}" alt="{{ $candidate->full_name }}" class="h-14 w-14 rounded-lg object-cover border border-emerald-500/40">
                            <span class="text-xs text-[var(--phr-muted)]">Saved photo (kept unless you upload a replacement)</span>
                        </div>
                    @endif
                    <input id="photo" type="file" name="photo" accept=".jpg,.jpeg,.png,.webp"
                           class="w-full rounded-xl border border-[var(--phr-border-strong)] bg-[var(--phr-bg)] px-3.5 py-2 text-sm">
                </div>
            </div>

            @if($candidate->exists)
                <div class="flex flex-wrap items-center justify-between gap-3 rounded-2xl border border-[var(--phr-border)] bg-[var(--phr-bg)]/60 p-4">
                    <div>
                        <p class="text-sm font-bold text-[var(--phr-text)]">Candidate Flight Docs &amp; Dossier Uploads</p>
                        <p class="text-xs text-[var(--phr-muted)]">Upload Airline Ticket, Shram, Visa, Contracts, SSF, Majurinama, Passport Copy, and download Dossier PDF from Candidate Flight Docs.</p>
                    </div>
                    <a href="{{ route('admin.flight-docs.show', $candidate) }}" class="phr-btn-secondary px-4 py-2 text-xs">
                        Open Candidate Flight Docs &rarr;
                    </a>
                </div>
            @endif

            <div class="flex flex-wrap items-center justify-between gap-3 pt-2 border-t border-[var(--phr-border)]">
                <div class="flex flex-wrap items-center gap-3">
                    <button type="submit" class="phr-btn-primary text-sm">
                        {{ $candidate->exists ? 'Update Candidate' : 'Create Candidate' }}
                    </button>
                    <a href="{{ route('admin.candidates.index') }}" class="rounded-xl border border-[var(--phr-border)] px-4 py-2.5 text-sm font-semibold hover:bg-[var(--phr-bg)]">Cancel</a>
                </div>
            </div>
        </form>
    </div>
</x-layouts.admin>
