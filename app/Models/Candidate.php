<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Candidate extends Model
{
    public const STAGES = [
        'New',
        'Interview',
        'Approved',
        'Final Approval',
        'Ticketed',
        'Deployed',
        'Rejected',
    ];

    public const TRACKING_STAGES = [
        'New',
        'Interview',
        'Approved',
        'Final Approval',
        'Ticketed',
        'Deployed',
    ];

    public const DOSSIER_TYPES = [
        'airline_ticket' => '1. Airline Ticket',
        'shram' => '2. Shram',
        'visa' => '3. Visa',
        'english_contract' => '4. English Contract',
        'nepali_contract' => '5. Nepali Contract',
        'ssf_payment' => '6. SSF Payment',
        'majurinama' => '7. Majurinama',
        'passport_copy' => '8. Passport Copy',
    ];

    protected $fillable = [
        'user_id',
        'full_name',
        'passport_no',
        'mofa_no',
        'visa_date',
        'deployment_date',
        'country',
        'stage',
        'shram_ready',
        'job_title',
        'company_name',
        'prepared_by_name',
        'photo',
        'dossier_files',
    ];

    protected function casts(): array
    {
        return [
            'visa_date' => 'date',
            'deployment_date' => 'date',
            'dossier_files' => 'array',
        ];
    }

    public function agent(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function stageHistories(): HasMany
    {
        return $this->hasMany(CandidateStageHistory::class, 'candidate_id')->orderByDesc('changed_at');
    }

    public function trackingProgress(): int
    {
        $index = array_search($this->stage, self::TRACKING_STAGES, true);
        if ($index === false) {
            return 0;
        }

        return (int) round((($index + 1) / count(self::TRACKING_STAGES)) * 100);
    }

    public function hasDossierFile(string $key): bool
    {
        return ! empty($this->dossier_files[$key]['path']);
    }

    public function photoUrl(): ?string
    {
        if (! $this->photo) {
            return null;
        }

        if (file_exists(public_path('storage/candidates/'.$this->photo))) {
            return asset('storage/candidates/'.$this->photo);
        }

        if (file_exists(public_path('uploads/candidates/'.$this->photo))) {
            return asset('uploads/candidates/'.$this->photo);
        }

        if (file_exists(public_path('uploads/'.$this->photo))) {
            return asset('uploads/'.$this->photo);
        }

        return null;
    }
}
