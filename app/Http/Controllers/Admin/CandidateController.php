<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\CandidateRequest;
use App\Models\Candidate;
use App\Models\User;
use App\Services\ActivityLogger;
use App\Services\CandidateTrackingService;
use App\Services\FileUploadService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class CandidateController extends Controller
{
    public function index(Request $request): View
    {
        Gate::authorize('viewAny', Candidate::class);

        $q = $request->string('q')->trim()->toString();
        $stage = $request->string('stage')->toString();

        $candidates = Candidate::query()
            ->with('agent')
            ->when($q, function ($query) use ($q): void {
                $query->where(function ($sub) use ($q): void {
                    $sub->where('full_name', 'like', "%{$q}%")
                        ->orWhere('passport_no', 'like', "%{$q}%")
                        ->orWhere('mofa_no', 'like', "%{$q}%");
                });
            })
            ->when($stage && in_array($stage, Candidate::STAGES, true), fn ($query) => $query->where('stage', $stage))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        $agents = User::query()
            ->where('status', 'active')
            ->orderBy('name')
            ->get();

        return view('admin.candidates.index', compact('candidates', 'agents', 'q', 'stage'));
    }

    public function deployments(Request $request): View
    {
        Gate::authorize('viewAny', Candidate::class);

        $country = $request->string('country')->trim()->toString();
        $deployed = Candidate::query()
            ->with('agent')
            ->whereIn('stage', ['Final Approval', 'Ticketed', 'Deployed'])
            ->when($country, fn ($q) => $q->where('country', 'like', "%{$country}%"))
            ->latest('updated_at')
            ->paginate(15)
            ->withQueryString();

        $summary = [
            'deployed' => Candidate::query()->where('stage', 'Deployed')->count(),
            'ticketed' => Candidate::query()->where('stage', 'Ticketed')->count(),
            'shram_ready' => Candidate::query()->where('shram_ready', 'Yes')->count(),
        ];

        return view('admin.candidates.deployments', compact('deployed', 'summary', 'country'));
    }

    public function create(): View
    {
        Gate::authorize('create', Candidate::class);

        $agents = User::query()->where('status', 'active')->orderBy('name')->get();

        return view('admin.candidates.form', [
            'candidate' => new Candidate(['stage' => 'New', 'shram_ready' => 'No']),
            'agents' => $agents,
        ]);
    }

    public function store(CandidateRequest $request, FileUploadService $files, CandidateTrackingService $tracker, ActivityLogger $logger): RedirectResponse
    {
        Gate::authorize('create', Candidate::class);

        $data = $request->validated();
        unset($data['dossier']);
        $data['mofa_no'] = $this->normalizeMofa($data['mofa_no'] ?? null);
        $data['prepared_by_name'] = $request->user()?->name;

        if ($request->hasFile('photo')) {
            $data['photo'] = $files->storeImage($request->file('photo'), 'candidates', null, 800);
        }

        $candidate = Candidate::query()->create($data);
        $this->processDossierUploads($request, $candidate, $files);

        $tracker->updateStage($candidate, $candidate->stage, 'Initial record created');
        $logger->log('candidate.created', "Added candidate: {$candidate->full_name} ({$candidate->passport_no})", $candidate);

        return redirect()->route('admin.candidates.edit', $candidate)->with('success', 'Candidate saved successfully.');
    }

    public function edit(Candidate $candidate): View
    {
        Gate::authorize('update', $candidate);

        $agents = User::query()->where('status', 'active')->orderBy('name')->get();

        return view('admin.candidates.form', compact('candidate', 'agents'));
    }

    public function update(CandidateRequest $request, Candidate $candidate, FileUploadService $files, CandidateTrackingService $tracker, ActivityLogger $logger): RedirectResponse
    {
        Gate::authorize('update', $candidate);

        $data = $request->validated();
        unset($data['dossier']);
        $data['mofa_no'] = $this->normalizeMofa($data['mofa_no'] ?? null);
        if (! $candidate->prepared_by_name || $request->hasFile('photo') || $request->hasFile('dossier')) {
            $data['prepared_by_name'] = $request->user()?->name;
        }
        $oldStage = $candidate->stage;

        if ($request->hasFile('photo')) {
            $data['photo'] = $files->storeImage($request->file('photo'), 'candidates', $candidate->photo, 800);
        } else {
            unset($data['photo']);
        }

        $candidate->update($data);
        $this->processDossierUploads($request, $candidate, $files);

        if ($oldStage !== $candidate->stage) {
            $tracker->updateStage($candidate, $candidate->stage, 'Updated via candidate editor');
        }

        $logger->log('candidate.updated', "Updated candidate: {$candidate->full_name}", $candidate);

        return redirect()->route('admin.candidates.edit', $candidate)->with('success', 'Candidate and dossier updated successfully.');
    }

    public function downloadDossierFile(Request $request, Candidate $candidate, string $slot): StreamedResponse
    {
        Gate::authorize('view', $candidate);

        abort_unless(array_key_exists($slot, Candidate::DOSSIER_TYPES), 404);
        $meta = $candidate->dossier_files[$slot] ?? null;
        abort_unless($meta && ! empty($meta['path']) && Storage::disk('local')->exists($meta['path']), 404);

        $filename = $meta['original_name'] ?? "{$slot}.pdf";
        if ($request->boolean('download')) {
            return Storage::disk('local')->download($meta['path'], $filename);
        }

        return Storage::disk('local')->response($meta['path'], $filename, [
            'Content-Type' => $meta['mime'] ?? 'application/octet-stream',
            'Content-Disposition' => "inline; filename=\"{$filename}\"",
        ]);
    }

    public function clearanceBundle(Request $request, Candidate $candidate): View
    {
        Gate::authorize('view', $candidate);
        $candidate->loadMissing('agent');

        return view('admin.candidates.clearance-bundle', [
            'candidate' => $candidate,
            'preparedBy' => $request->user()?->name ?: 'Operations Officer',
        ]);
    }

    public function downloadClearancePdf(Request $request, Candidate $candidate): RedirectResponse
    {
        Gate::authorize('view', $candidate);

        return redirect()->route('admin.candidates.clearance-bundle', [$candidate, 'autoprint' => 1]);
    }

    public function updateStage(Request $request, Candidate $candidate, CandidateTrackingService $tracker, ActivityLogger $logger): RedirectResponse
    {
        Gate::authorize('update', $candidate);

        $validated = $request->validate([
            'stage' => ['required', Rule::in(Candidate::STAGES)],
        ]);

        $tracker->updateStage($candidate, $validated['stage']);
        $logger->log('candidate.stage_updated', "Updated {$candidate->full_name} stage to {$validated['stage']}", $candidate);

        return back()->with('success', "Stage updated to {$validated['stage']}.");
    }

    public function bulkAction(Request $request, CandidateTrackingService $tracker, ActivityLogger $logger): RedirectResponse
    {
        Gate::authorize('create', Candidate::class);

        $validated = $request->validate([
            'bulk_action' => ['required', Rule::in(['stage', 'delete'])],
            'bulk_stage' => ['nullable', 'required_if:bulk_action,stage', Rule::in(Candidate::STAGES)],
            'ids' => ['required', 'array', 'min:1'],
            'ids.*' => ['integer', 'exists:candidates,id'],
        ]);

        $candidates = Candidate::query()->whereIn('id', $validated['ids'])->get();

        if ($validated['bulk_action'] === 'delete') {
            foreach ($candidates as $candidate) {
                Storage::disk('local')->deleteDirectory("dossiers/{$candidate->id}");
                $candidate->delete();
            }
            $logger->log('candidate.bulk_deleted', 'Deleted '.count($candidates).' candidates in bulk.');

            return back()->with('success', count($candidates).' candidates deleted.');
        }

        foreach ($candidates as $candidate) {
            $tracker->updateStage($candidate, $validated['bulk_stage'], 'Bulk stage update');
        }
        $logger->log('candidate.bulk_stage', 'Bulk updated '.count($candidates)." candidates to {$validated['bulk_stage']}.");

        return back()->with('success', count($candidates)." candidates updated to {$validated['bulk_stage']}.");
    }

    public function importCsv(Request $request, ActivityLogger $logger): RedirectResponse
    {
        Gate::authorize('create', Candidate::class);

        $request->validate([
            'csv_file' => ['required', 'file', 'mimes:csv,txt', 'max:5120'],
        ]);

        $handle = fopen($request->file('csv_file')->getRealPath(), 'r');
        if (! $handle) {
            return back()->withErrors(['csv_file' => 'Unable to read the uploaded CSV file.']);
        }

        $header = fgetcsv($handle);
        if (! $header || count($header) < 2) {
            fclose($handle);

            return back()->withErrors(['csv_file' => 'CSV header row is missing or invalid.']);
        }

        $agentsByName = User::query()->pluck('id', 'name')->all();
        $fallbackUserId = $request->user()->id;
        $imported = 0;

        while (($row = fgetcsv($handle)) !== false) {
            $name = trim((string) ($row[0] ?? ''));
            $passport = trim((string) ($row[1] ?? ''));
            if ($name === '' || $passport === '') {
                continue;
            }

            $stage = in_array(trim((string) ($row[7] ?? '')), Candidate::STAGES, true) ? trim((string) $row[7]) : 'New';
            $shram = trim((string) ($row[8] ?? '')) === 'Yes' ? 'Yes' : 'No';
            $agentName = trim((string) ($row[6] ?? ''));
            $agentId = $agentsByName[$agentName] ?? $fallbackUserId;

            Candidate::query()->updateOrCreate(
                ['passport_no' => $passport],
                [
                    'user_id' => $agentId,
                    'full_name' => $name,
                    'mofa_no' => $this->normalizeMofa($row[2] ?? null),
                    'job_title' => trim((string) ($row[3] ?? '')) ?: null,
                    'country' => trim((string) ($row[4] ?? '')) ?: null,
                    'company_name' => trim((string) ($row[5] ?? '')) ?: null,
                    'stage' => $stage,
                    'shram_ready' => $shram,
                    'visa_date' => ! empty($row[9]) && strtotime((string) $row[9]) ? date('Y-m-d', strtotime((string) $row[9])) : null,
                    'deployment_date' => ! empty($row[10]) && strtotime((string) $row[10]) ? date('Y-m-d', strtotime((string) $row[10])) : null,
                ]
            );
            $imported++;
        }

        fclose($handle);
        $logger->log('candidate.csv_imported', "Imported {$imported} candidate records from CSV.");

        return back()->with('success', "Successfully imported {$imported} candidate(s) from CSV.");
    }

    public function export(): StreamedResponse
    {
        Gate::authorize('viewAny', Candidate::class);

        return response()->streamDownload(function (): void {
            $out = fopen('php://output', 'w');
            fputcsv($out, [
                'Name', 'Passport', 'MOFA', 'Job', 'Country', 'Company',
                'Agent', 'Stage', 'Shram', 'Visa Date', 'Deploy Date', 'Created',
            ]);

            Candidate::query()->with('agent')->latest()->chunk(200, function ($rows) use ($out): void {
                foreach ($rows as $row) {
                    fputcsv($out, array_map($this->sanitizeCsvCell(...), [
                        $row->full_name,
                        $row->passport_no,
                        $row->mofa_no,
                        $row->job_title,
                        $row->country,
                        $row->company_name,
                        $row->agent?->name,
                        $row->stage,
                        $row->shram_ready,
                        $row->visa_date?->format('Y-m-d'),
                        $row->deployment_date?->format('Y-m-d'),
                        $row->created_at?->format('Y-m-d H:i:s'),
                    ]));
                }
            });

            fclose($out);
        }, 'candidates-'.now()->format('Y-m-d').'.csv', [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    public function destroy(Candidate $candidate, FileUploadService $files, ActivityLogger $logger): RedirectResponse
    {
        Gate::authorize('delete', $candidate);

        $name = $candidate->full_name;
        $files->delete('candidates', $candidate->photo);
        foreach ($candidate->dossier_files ?? [] as $meta) {
            if (! empty($meta['path']) && Storage::disk('local')->exists($meta['path'])) {
                Storage::disk('local')->delete($meta['path']);
            }
        }
        Storage::disk('local')->deleteDirectory("dossiers/{$candidate->id}");
        $candidate->delete();
        $logger->log('candidate.deleted', "Deleted candidate: {$name}");

        return redirect()->route('admin.candidates.index')->with('success', 'Candidate deleted.');
    }

    private function processDossierUploads(Request $request, Candidate $candidate, FileUploadService $files): void
    {
        $dossier = $candidate->dossier_files ?? [];
        $updated = false;

        foreach (array_keys(Candidate::DOSSIER_TYPES) as $slot) {
            if ($request->hasFile("dossier.{$slot}")) {
                $oldPath = $dossier[$slot]['path'] ?? null;
                $dossier[$slot] = $files->storePrivateDossier($request->file("dossier.{$slot}"), $candidate->id, $slot, $oldPath);
                $updated = true;
            }
        }

        if ($updated) {
            $candidate->update(['dossier_files' => $dossier]);
        }
    }

    private function normalizeMofa(?string $mofa): ?string
    {
        $trimmed = trim((string) $mofa);
        if ($trimmed === '') {
            return null;
        }

        return str_starts_with($trimmed, 'E-') ? $trimmed : 'E-'.$trimmed;
    }

    private function sanitizeCsvCell(?string $value): string
    {
        $str = (string) ($value ?? '');
        if ($str !== '' && in_array($str[0], ['=', '+', '-', '@', "\t", "\r"], true)) {
            return "'".$str;
        }

        return $str;
    }
}
