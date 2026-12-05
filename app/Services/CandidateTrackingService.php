<?php

namespace App\Services;

use App\Models\Candidate;
use App\Models\CandidateStageHistory;
use Illuminate\Support\Facades\Auth;

class CandidateTrackingService
{
    public function findByPassport(string $passport): ?Candidate
    {
        $normalized = trim($passport);
        if ($normalized === '') {
            return null;
        }

        return Candidate::query()
            ->with(['stageHistories.changedBy'])
            ->where('passport_no', $normalized)
            ->first();
    }

    public function updateStage(Candidate $candidate, string $newStage, ?string $notes = null): Candidate
    {
        $shramReady = $newStage === 'Final Approval' ? 'No' : $candidate->shram_ready;

        $candidate->update([
            'stage' => $newStage,
            'shram_ready' => $shramReady,
        ]);

        CandidateStageHistory::query()->create([
            'candidate_id' => $candidate->id,
            'stage' => $newStage,
            'changed_by' => Auth::id(),
            'notes' => $notes,
            'changed_at' => now(),
        ]);

        return $candidate;
    }
}
