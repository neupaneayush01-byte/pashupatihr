<x-layouts.admin :title="$vacancy->exists ? 'Edit Job Demand' : 'Add Job Demand'">
    <div class="phr-card p-6 sm:p-8 max-w-4xl">
        <form method="POST"
              action="{{ $vacancy->exists ? route('admin.vacancies.update', $vacancy) : route('admin.vacancies.store') }}"
              enctype="multipart/form-data"
              class="space-y-5">
            @csrf
            @if($vacancy->exists) @method('PUT') @endif

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label for="title" class="block text-sm font-semibold mb-1.5">Job Position Title *</label>
                    <input id="title" type="text" name="title" value="{{ old('title', $vacancy->title) }}" required
                           class="w-full rounded-xl border border-[var(--phr-border-strong)] bg-[var(--phr-bg)] px-3.5 py-2.5 text-sm">
                </div>
                <div>
                    <label for="country" class="block text-sm font-semibold mb-1.5">Country *</label>
                    <input id="country" type="text" name="country" value="{{ old('country', $vacancy->country) }}" required
                           class="w-full rounded-xl border border-[var(--phr-border-strong)] bg-[var(--phr-bg)] px-3.5 py-2.5 text-sm">
                </div>
                <div>
                    <label for="category" class="block text-sm font-semibold mb-1.5">Category / Sector</label>
                    <input id="category" type="text" name="category" value="{{ old('category', $vacancy->category) }}"
                           class="w-full rounded-xl border border-[var(--phr-border-strong)] bg-[var(--phr-bg)] px-3.5 py-2.5 text-sm">
                </div>
                <div>
                    <label for="company_name" class="block text-sm font-semibold mb-1.5">Employer Company</label>
                    <input id="company_name" type="text" name="company_name" value="{{ old('company_name', $vacancy->company_name) }}"
                           class="w-full rounded-xl border border-[var(--phr-border-strong)] bg-[var(--phr-bg)] px-3.5 py-2.5 text-sm">
                </div>
                <div>
                    <label for="salary" class="block text-sm font-semibold mb-1.5">Salary Amount</label>
                    <input id="salary" type="text" name="salary" value="{{ old('salary', $vacancy->salary) }}" placeholder="e.g. 1500 - 1800"
                           class="w-full rounded-xl border border-[var(--phr-border-strong)] bg-[var(--phr-bg)] px-3.5 py-2.5 text-sm">
                </div>
                <div>
                    <label for="currency" class="block text-sm font-semibold mb-1.5">Currency</label>
                    <input id="currency" type="text" name="currency" value="{{ old('currency', $vacancy->currency) }}" placeholder="e.g. AED, SAR, QAR, JPY"
                           class="w-full rounded-xl border border-[var(--phr-border-strong)] bg-[var(--phr-bg)] px-3.5 py-2.5 text-sm">
                </div>
                <div>
                    <label for="positions_count" class="block text-sm font-semibold mb-1.5">Positions Needed *</label>
                    <input id="positions_count" type="number" name="positions_count" value="{{ old('positions_count', $vacancy->positions_count) }}" required min="1"
                           class="w-full rounded-xl border border-[var(--phr-border-strong)] bg-[var(--phr-bg)] px-3.5 py-2.5 text-sm">
                </div>
                <div>
                    <label for="contract_period" class="block text-sm font-semibold mb-1.5">Contract Period</label>
                    <input id="contract_period" type="text" name="contract_period" value="{{ old('contract_period', $vacancy->contract_period) }}" placeholder="e.g. 2 Years"
                           class="w-full rounded-xl border border-[var(--phr-border-strong)] bg-[var(--phr-bg)] px-3.5 py-2.5 text-sm">
                </div>
                <div>
                    <label for="status" class="block text-sm font-semibold mb-1.5">Status *</label>
                    <select id="status" name="status" required class="w-full rounded-xl border border-[var(--phr-border-strong)] bg-[var(--phr-bg)] px-3.5 py-2.5 text-sm">
                        @foreach(\App\Models\JobVacancy::STATUSES as $st)
                            <option value="{{ $st }}" @selected(old('status', $vacancy->status) === $st)>{{ ucfirst($st) }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label for="expires_at" class="block text-sm font-semibold mb-1.5">Valid Through Date</label>
                    <input id="expires_at" type="date" name="expires_at" value="{{ old('expires_at', $vacancy->expires_at?->format('Y-m-d')) }}"
                           class="w-full rounded-xl border border-[var(--phr-border-strong)] bg-[var(--phr-bg)] px-3.5 py-2.5 text-sm">
                </div>
            </div>

            <div>
                <label for="description" class="block text-sm font-semibold mb-1.5">Job Description *</label>
                <textarea id="description" name="description" rows="4" required
                          class="w-full rounded-xl border border-[var(--phr-border-strong)] bg-[var(--phr-bg)] px-3.5 py-2.5 text-sm">{{ old('description', $vacancy->description) }}</textarea>
            </div>
            <div>
                <label for="facilities" class="block text-sm font-semibold mb-1.5">Salary & Facilities (Food, Accommodation, Medical, Tickets)</label>
                <textarea id="facilities" name="facilities" rows="3"
                          class="w-full rounded-xl border border-[var(--phr-border-strong)] bg-[var(--phr-bg)] px-3.5 py-2.5 text-sm">{{ old('facilities', $vacancy->facilities) }}</textarea>
            </div>
            <div>
                <label for="requirements" class="block text-sm font-semibold mb-1.5">Candidate Requirements</label>
                <textarea id="requirements" name="requirements" rows="3"
                          class="w-full rounded-xl border border-[var(--phr-border-strong)] bg-[var(--phr-bg)] px-3.5 py-2.5 text-sm">{{ old('requirements', $vacancy->requirements) }}</textarea>
            </div>
            <div>
                <label for="image" class="block text-sm font-semibold mb-1.5">Job Demand Banner Image (max 15MB)</label>
                @if($vacancy->exists && $vacancy->imageUrl())
                    <div class="mb-2 flex items-center gap-3 rounded-xl border border-[var(--phr-border)] bg-[var(--phr-bg)] p-2">
                        <img src="{{ $vacancy->imageUrl() }}" alt="{{ $vacancy->title }}" class="h-24 w-auto max-w-[200px] rounded-lg object-contain bg-white border border-emerald-500/40">
                        <span class="text-xs text-[var(--phr-text-muted)]">Current saved banner (full preview)</span>
                    </div>
                @endif
                <input id="image" type="file" name="image" accept=".jpg,.jpeg,.png,.webp"
                       class="w-full rounded-xl border border-[var(--phr-border-strong)] bg-[var(--phr-bg)] px-3.5 py-2 text-sm">
            </div>

            <div class="flex items-center gap-3 pt-2">
                <button type="submit" class="phr-btn-primary px-7 py-2.5 text-sm">{{ $vacancy->exists ? 'Update Demand' : 'Save Job Demand' }}</button>
                <a href="{{ route('admin.vacancies.index') }}" class="text-sm font-semibold text-[var(--phr-text-muted)] hover:underline">Cancel</a>
            </div>
        </form>
    </div>
</x-layouts.admin>
