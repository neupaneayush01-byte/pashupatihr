<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="noindex,nofollow">
    <title>Clearance Dossier — {{ $candidate->full_name }} | Pashupati HR Solution</title>
    <link rel="icon" type="image/png" href="{{ asset('images/phr-logo-transparent.png') }}">
    @vite(['resources/css/app.css'])
    <style>
        @media print {
            .no-print { display: none !important; }
            body { background: #ffffff !important; padding: 0 !important; }
            .dossier-sheet { box-shadow: none !important; border: none !important; max-width: 100% !important; margin: 0 !important; padding: 0 !important; }
            .page-break { page-break-before: always; }
        }
    </style>
</head>
<body class="bg-slate-100 text-slate-900 antialiased py-6 px-4">
    <div class="no-print mx-auto max-w-4xl mb-5 flex flex-wrap items-center justify-center gap-3">
        <button type="button" onclick="window.print()"
                class="phr-btn-primary px-6 py-2.5 text-xs sm:text-sm cursor-pointer">
            Print / Save Dossier PDF
        </button>
        <a href="{{ route('admin.flight-docs.show', $candidate) }}"
           class="rounded-full border border-slate-300 bg-white px-5 py-2.5 text-xs sm:text-sm font-semibold text-slate-700 hover:bg-slate-50 transition">
            Back to Flight Docs
        </a>
    </div>

    <main class="dossier-sheet mx-auto max-w-4xl rounded-2xl border border-slate-200 bg-white p-6 sm:p-10 shadow-xl space-y-7">
        <header class="flex flex-wrap items-center justify-between gap-4 border-b border-slate-200 pb-5">
            <div class="flex items-center gap-3">
                <img src="{{ asset('images/phr-logo-transparent.png') }}" alt="Pashupati HR Solution" class="h-12 w-auto object-contain">
                <div>
                    <h1 class="text-lg font-extrabold text-[#006233]">Pashupati HR Solution Pvt. Ltd.</h1>
                    <p class="text-[11px] text-slate-500">Gov. Lic. No: 1400/074/075 &bull; Reg: 175331/074/075 &bull; Battisputali-9, Kathmandu</p>
                </div>
            </div>
            <div class="text-right text-xs text-slate-500">
                <p class="font-bold text-slate-800 uppercase">Candidate Clearance Dossier</p>
                <p>Generated: {{ now()->format('d M Y, h:i A') }}</p>
            </div>
        </header>

        <section class="flex flex-wrap items-center gap-5 rounded-2xl border border-slate-200 bg-slate-50 p-5">
            @if($candidate->photoUrl())
                <img src="{{ $candidate->photoUrl() }}" alt="{{ $candidate->full_name }}" class="h-20 w-20 rounded-xl object-cover border-2 border-emerald-600/40 shrink-0">
            @else
                <div class="flex h-20 w-20 items-center justify-center rounded-xl border-2 border-emerald-600/30 bg-emerald-50 text-3xl font-extrabold text-emerald-700 shrink-0">
                    {{ strtoupper(substr($candidate->full_name, 0, 1)) }}
                </div>
            @endif
            <div class="space-y-1">
                <h2 class="text-xl font-extrabold text-slate-900">{{ $candidate->full_name }}</h2>
                <p class="text-sm font-bold text-emerald-700">Passport No: {{ $candidate->passport_no }}</p>
                <p class="text-xs text-slate-600">Destination Country: <strong class="text-slate-900">{{ $candidate->country ?: '-' }}</strong> &bull; Pipeline Stage: <strong class="text-slate-900">{{ $candidate->stage }}</strong></p>
            </div>
        </section>

        <section>
            <h3 class="text-xs font-extrabold uppercase tracking-wider text-emerald-700 mb-3">Sourcing &amp; Job Specifications</h3>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-x-8 gap-y-2.5 border-y border-slate-200 py-4 text-xs sm:text-sm">
                <div class="flex justify-between gap-4 border-b border-slate-100 pb-1.5">
                    <span class="text-slate-500">Job Position</span>
                    <strong class="text-slate-900">{{ $candidate->job_title ?: '-' }}</strong>
                </div>
                <div class="flex justify-between gap-4 border-b border-slate-100 pb-1.5">
                    <span class="text-slate-500">Employer Company</span>
                    <strong class="text-slate-900">{{ $candidate->company_name ?: '-' }}</strong>
                </div>
                <div class="flex justify-between gap-4 border-b border-slate-100 pb-1.5">
                    <span class="text-slate-500">Destination Country</span>
                    <strong class="text-slate-900">{{ $candidate->country ?: '-' }}</strong>
                </div>
                <div class="flex justify-between gap-4 border-b border-slate-100 pb-1.5">
                    <span class="text-slate-500">Visa Approved Date</span>
                    <strong class="text-slate-900">{{ $candidate->visa_date?->format('Y-m-d') ?? '-' }}</strong>
                </div>
                <div class="flex justify-between gap-4 pb-1">
                    <span class="text-slate-500">Expected Deployment Date</span>
                    <strong class="text-slate-900">{{ $candidate->deployment_date?->format('Y-m-d') ?? '-' }}</strong>
                </div>
                <div class="flex justify-between gap-4 pb-1">
                    <span class="text-slate-500">Shram Clearance</span>
                    <strong class="{{ $candidate->shram_ready === 'Yes' ? 'text-emerald-700' : 'text-amber-700' }}">
                        {{ $candidate->shram_ready === 'Yes' ? 'Cleared / Ready' : 'Pending' }}
                    </strong>
                </div>
            </div>
        </section>

        <section>
            <h3 class="text-xs font-extrabold uppercase tracking-wider text-emerald-700 mb-3">Dossier File Clearance Checklist</h3>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                @foreach(\App\Models\Candidate::DOSSIER_TYPES as $slot => $label)
                    @php($hasFile = $candidate->hasDossierFile($slot))
                    <div class="flex items-center justify-between rounded-xl border border-slate-200 px-4 py-2.5 text-xs sm:text-sm">
                        <span class="font-semibold text-slate-800">{{ $label }}</span>
                        @if($hasFile)
                            <span class="rounded-md bg-emerald-100 px-2.5 py-0.5 text-[10px] font-extrabold uppercase text-emerald-800">Cleared</span>
                        @else
                            <span class="rounded-md bg-red-100 px-2.5 py-0.5 text-[10px] font-extrabold uppercase text-red-700">Pending</span>
                        @endif
                    </div>
                @endforeach
            </div>
        </section>

        <section class="grid grid-cols-1 sm:grid-cols-2 gap-10 pt-8 border-b border-slate-200 pb-6 text-center text-xs">
            <div>
                <div class="border-t border-slate-400 pt-2">
                    <p class="font-semibold uppercase text-slate-500">Prepared By</p>
                    <p class="mt-0.5 font-extrabold uppercase text-slate-900">{{ $candidate->prepared_by_name ?: $preparedBy }}</p>
                    <p class="text-[11px] text-slate-400">Signature &amp; Date</p>
                </div>
            </div>
            <div>
                <div class="border-t border-slate-400 pt-2">
                    <p class="font-semibold uppercase text-slate-500">Authorized By (Director / Seal)</p>
                    <p class="mt-0.5 font-extrabold uppercase text-slate-900">Pashupati HR Solution Pvt. Ltd.</p>
                    <p class="text-[11px] text-slate-400">Signature &amp; Date</p>
                </div>
            </div>
        </section>

        @foreach(\App\Models\Candidate::DOSSIER_TYPES as $slot => $label)
            @if($candidate->hasDossierFile($slot))
                @php($meta = $candidate->dossier_files[$slot])
                @php($fileUrl = route('admin.candidates.dossier.download', [$candidate, $slot]))
                <section class="page-break pt-4 space-y-3">
                    <div class="flex flex-wrap items-center justify-between gap-2 border-b border-slate-200 pb-2">
                        <h4 class="text-xs font-extrabold uppercase tracking-wider text-slate-600">
                            Appendix File: {{ $label }}
                        </h4>
                        <div class="flex items-center gap-3 text-xs font-semibold text-slate-500">
                            <span>{{ strtoupper($candidate->passport_no) }} / {{ strtoupper($candidate->full_name) }}</span>
                            <a href="{{ route('admin.candidates.dossier.download', [$candidate, $slot, 'download' => 1]) }}"
                               class="no-print text-emerald-700 hover:underline">
                                Save File
                            </a>
                        </div>
                    </div>

                    @if(in_array($meta['extension'] ?? '', ['jpg', 'jpeg', 'png', 'webp'], true))
                        <div class="rounded-xl border border-slate-200 bg-white p-3 text-center">
                            <img src="{{ $fileUrl }}" alt="{{ $label }}" class="mx-auto w-full max-w-full h-auto rounded-lg object-contain">
                        </div>
                    @else
                        <div class="space-y-4">
                            <div class="pdf-canvas-pages space-y-4 bg-white" data-pdf-url="{{ $fileUrl }}"></div>
                            <div class="pdf-fallback-wrapper rounded-xl border border-slate-200 bg-white overflow-hidden shadow-xs">
                                <iframe src="{{ $fileUrl }}#toolbar=0&navpanes=0&scrollbar=0&view=FitH" title="{{ $label }}" class="w-full border-0 bg-white block" style="height: 1140px;"></iframe>
                            </div>
                        </div>
                    @endif
                </section>
            @endif
        @endforeach
    </main>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdf.js/3.11.174/pdf.min.js" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
    <script>
        (async function () {
            const containers = Array.from(document.querySelectorAll('.pdf-canvas-pages[data-pdf-url]'));
            const autoPrint = new URLSearchParams(window.location.search).get('autoprint') === '1';

            const renderContainer = async (box) => {
                if (typeof window.pdfjsLib === 'undefined') return;
                window.pdfjsLib.GlobalWorkerOptions.workerSrc = 'https://cdnjs.cloudflare.com/ajax/libs/pdf.js/3.11.174/pdf.worker.min.js';
                const pdf = await window.pdfjsLib.getDocument({ url: box.dataset.pdfUrl, withCredentials: true }).promise;

                for (let pageNo = 1; pageNo <= pdf.numPages; pageNo++) {
                    const page = await pdf.getPage(pageNo);
                    const baseViewport = page.getViewport({ scale: 1 });
                    const targetWidth = box.clientWidth || 780;
                    const renderScale = Math.max(2, (targetWidth / baseViewport.width) * 1.5);
                    const viewport = page.getViewport({ scale: renderScale });

                    const canvas = document.createElement('canvas');
                    canvas.width = Math.floor(viewport.width);
                    canvas.height = Math.floor(viewport.height);
                    canvas.className = 'w-full h-auto block rounded-xl border border-slate-200 bg-white';
                    box.appendChild(canvas);

                    const ctx = canvas.getContext('2d');
                    await page.render({ canvasContext: ctx, viewport }).promise;
                }

                const fallback = box.nextElementSibling;
                if (fallback && fallback.classList.contains('pdf-fallback-wrapper')) {
                    fallback.classList.add('hidden');
                }
            };

            try {
                await Promise.all(containers.map((box) => renderContainer(box).catch(() => {})));
            } finally {
                if (autoPrint) {
                    setTimeout(() => window.print(), 350);
                }
            }
        })();
    </script>
</body>
</html>
