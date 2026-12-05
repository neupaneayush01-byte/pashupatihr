<?php

namespace App\Http\Controllers\Portal;

use App\Http\Controllers\Controller;
use App\Models\Candidate;
use App\Services\ActivityLogger;
use App\Services\FileUploadService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class FlightDocsController extends Controller
{
    public function index(Request $request): View
    {
        Gate::authorize('viewAny', Candidate::class);

        $q = $request->string('q')->trim()->toString();
        $candidates = Candidate::query()
            ->with('agent')
            ->when($q, function ($query) use ($q): void {
                $query->where(function ($sub) use ($q): void {
                    $sub->where('full_name', 'like', "%{$q}%")
                        ->orWhere('passport_no', 'like', "%{$q}%")
                        ->orWhere('country', 'like', "%{$q}%");
                });
            })
            ->latest('updated_at')
            ->paginate(12)
            ->withQueryString();

        return view('admin.flight-docs.index', compact('candidates', 'q'));
    }

    public function show(Candidate $candidate): View
    {
        Gate::authorize('update', $candidate);
        $candidate->loadMissing('agent');

        return view('admin.flight-docs.show', compact('candidate'));
    }

    public function update(Request $request, Candidate $candidate, FileUploadService $files, ActivityLogger $logger): RedirectResponse
    {
        Gate::authorize('update', $candidate);

        $rules = [
            'shram_ready' => ['required', Rule::in(['No', 'Yes'])],
            'visa_date' => ['nullable', 'date'],
            'deployment_date' => ['nullable', 'date'],
            'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:15360'],
        ];

        foreach (array_keys(Candidate::DOSSIER_TYPES) as $slot) {
            $rules["dossier.{$slot}"] = ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png,webp', 'max:15360'];
        }

        $validated = $request->validate($rules);

        $updateData = [
            'shram_ready' => $validated['shram_ready'],
            'visa_date' => $validated['visa_date'] ?? null,
            'deployment_date' => $validated['deployment_date'] ?? null,
            'prepared_by_name' => $request->user()?->name ?: $candidate->prepared_by_name,
        ];

        if ($request->hasFile('photo')) {
            $updateData['photo'] = $files->storeImage($request->file('photo'), 'candidates', $candidate->photo, 800);
        }

        // Preserve previously uploaded slots unless explicitly replaced by a new file.
        $dossier = $candidate->dossier_files ?? [];
        foreach (array_keys(Candidate::DOSSIER_TYPES) as $slot) {
            if ($request->hasFile("dossier.{$slot}")) {
                $oldPath = $dossier[$slot]['path'] ?? null;
                $dossier[$slot] = $files->storePrivateDossier($request->file("dossier.{$slot}"), $candidate->id, $slot, $oldPath);
            }
        }
        $updateData['dossier_files'] = $dossier;

        $candidate->update($updateData);
        $logger->log('candidate.flight_docs_updated', "Updated flight & clearance dossier for {$candidate->full_name}", $candidate);

        return redirect()->route('admin.flight-docs.show', $candidate)
            ->with('success', 'Flight docs and clearance files saved. Open Dossier PDF anytime.');
    }
}
