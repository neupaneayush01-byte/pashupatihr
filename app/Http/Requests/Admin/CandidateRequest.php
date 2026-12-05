<?php

namespace App\Http\Requests\Admin;

use App\Models\Candidate;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class CandidateRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $rules = [
            'user_id' => ['required', 'exists:users,id'],
            'full_name' => ['required', 'string', 'max:120'],
            'passport_no' => ['required', 'string', 'max:50'],
            'mofa_no' => ['nullable', 'string', 'max:50'],
            'visa_date' => ['nullable', 'date'],
            'deployment_date' => ['nullable', 'date'],
            'country' => ['nullable', 'string', 'max:80'],
            'stage' => ['required', Rule::in(Candidate::STAGES)],
            'shram_ready' => ['required', Rule::in(['No', 'Yes'])],
            'job_title' => ['nullable', 'string', 'max:120'],
            'company_name' => ['nullable', 'string', 'max:120'],
            'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:15360'],
        ];

        foreach (array_keys(Candidate::DOSSIER_TYPES) as $slot) {
            $rules["dossier.{$slot}"] = ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png,webp', 'max:15360'];
        }

        return $rules;
    }
}
