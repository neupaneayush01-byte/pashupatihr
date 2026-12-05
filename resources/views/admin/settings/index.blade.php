<x-layouts.admin title="Website Customizer & Settings">
    <form method="POST" action="{{ route('admin.settings.update') }}" enctype="multipart/form-data" class="space-y-8 max-w-5xl">
        @csrf
        @method('PUT')

        @foreach($settings as $group => $items)
            <div class="phr-card p-6 space-y-5">
                <h2 class="text-lg font-extrabold text-[var(--phr-primary)] uppercase tracking-wide border-b border-[var(--phr-border)] pb-2">
                    {{ ucfirst($group) }} Customizer
                </h2>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                    @foreach($items as $setting)
                        <div class="{{ in_array($setting->type, ['textarea', 'video', 'image'], true) ? 'md:col-span-2' : '' }}">
                            <label for="setting-{{ $setting->key }}" class="block text-sm font-semibold mb-1.5">{{ $setting->label }}</label>

                            @if($setting->type === 'textarea')
                                <textarea id="setting-{{ $setting->key }}" name="settings[{{ $setting->key }}]" rows="3"
                                          class="w-full rounded-xl border border-[var(--phr-border-strong)] bg-[var(--phr-bg)] px-3.5 py-2.5 text-sm">{{ old("settings.{$setting->key}", $setting->value) }}</textarea>
                            @elseif($setting->type === 'image')
                                <div class="flex flex-wrap items-center gap-4 rounded-xl border border-[var(--phr-border)] bg-[var(--phr-bg)] p-3">
                                    @if($setting->value)
                                        <img src="{{ asset(ltrim($setting->value, '/')) }}" alt="{{ $setting->label }}" class="h-16 w-auto max-w-[200px] rounded border border-[var(--phr-border)] bg-slate-900/10 p-1 object-contain">
                                    @endif
                                    <input id="setting-{{ $setting->key }}" type="file" name="files[{{ $setting->key }}]" accept=".jpg,.jpeg,.png,.webp"
                                           class="rounded-xl border border-[var(--phr-border-strong)] bg-[var(--phr-surface)] px-3.5 py-2 text-xs">
                                </div>
                            @elseif($setting->type === 'video')
                                <div class="flex flex-col gap-3 rounded-xl border border-[var(--phr-border)] bg-[var(--phr-bg)] p-3">
                                    @if($setting->value)
                                        <video src="{{ asset(ltrim($setting->value, '/')) }}" controls muted class="max-h-40 rounded-lg border border-[var(--phr-border)] bg-black"></video>
                                        <p class="text-xs text-[var(--phr-muted)]">Current Video: {{ $setting->value }}</p>
                                    @else
                                        <p class="text-xs text-[var(--phr-muted)]">No custom hero video uploaded yet. Upload MP4, WebM, or MOV (max 50MB).</p>
                                    @endif
                                    <input id="setting-{{ $setting->key }}" type="file" name="files[{{ $setting->key }}]" accept=".mp4,.webm,.mov,.m4v"
                                           class="rounded-xl border border-[var(--phr-border-strong)] bg-[var(--phr-surface)] px-3.5 py-2 text-xs">
                                </div>
                            @elseif($setting->type === 'select_media')
                                <select id="setting-{{ $setting->key }}" name="settings[{{ $setting->key }}]"
                                        class="w-full rounded-xl border border-[var(--phr-border-strong)] bg-[var(--phr-bg)] px-3.5 py-2.5 text-sm">
                                    <option value="image" @selected(old("settings.{$setting->key}", $setting->value) === 'image')>Image Background</option>
                                    <option value="video" @selected(old("settings.{$setting->key}", $setting->value) === 'video')>Video Background</option>
                                </select>
                            @elseif($setting->type === 'color')
                                <div class="flex items-center gap-3" x-data="{ hex: '{{ old("settings.{$setting->key}", $setting->value ?: '#006233') }}' }">
                                    <input id="setting-{{ $setting->key }}" type="color" name="settings[{{ $setting->key }}]" x-model="hex"
                                           class="h-10 w-16 cursor-pointer rounded-lg border border-[var(--phr-border-strong)] bg-transparent p-1">
                                    <span class="rounded-lg border border-[var(--phr-border)] bg-[var(--phr-bg)] px-3 py-1.5 font-mono text-xs uppercase" x-text="hex"></span>
                                </div>
                            @elseif($setting->type === 'number')
                                <input id="setting-{{ $setting->key }}" type="number" name="settings[{{ $setting->key }}]" value="{{ old("settings.{$setting->key}", $setting->value) }}"
                                       class="w-full rounded-xl border border-[var(--phr-border-strong)] bg-[var(--phr-bg)] px-3.5 py-2.5 text-sm">
                            @else
                                <input id="setting-{{ $setting->key }}" type="{{ $setting->type === 'url' ? 'url' : 'text' }}" name="settings[{{ $setting->key }}]" value="{{ old("settings.{$setting->key}", $setting->value) }}"
                                       class="w-full rounded-xl border border-[var(--phr-border-strong)] bg-[var(--phr-bg)] px-3.5 py-2.5 text-sm">
                            @endif

                            @error("settings.{$setting->key}") <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                            @error("files.{$setting->key}") <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                        </div>
                    @endforeach
                </div>
            </div>
        @endforeach

        <div class="sticky bottom-4 z-20 flex justify-end">
            <button type="submit" class="phr-btn-primary px-8 py-3 text-sm shadow-lg">Save All Website Customizations</button>
        </div>
    </form>
</x-layouts.admin>
