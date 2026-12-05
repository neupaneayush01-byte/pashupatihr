<?php

namespace App\Http\Requests\Admin;

use App\Models\JobVacancy;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class JobVacancyRequest extends FormRequest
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
        $vacancyId = $this->route('vacancy')?->id;

        return [
            'title' => ['required', 'string', 'max:200'],
            'slug' => ['nullable', 'string', 'max:220', 'alpha_dash', Rule::unique('job_vacancies', 'slug')->ignore($vacancyId)],
            'country' => ['required', 'string', 'max:100'],
            'category' => ['nullable', 'string', 'max:100'],
            'company_name' => ['nullable', 'string', 'max:150'],
            'salary' => ['nullable', 'string', 'max:100'],
            'currency' => ['nullable', 'string', 'max:20'],
            'positions_count' => ['required', 'integer', 'min:1', 'max:5000'],
            'contract_period' => ['nullable', 'string', 'max:100'],
            'facilities' => ['nullable', 'string', 'max:2000'],
            'requirements' => ['nullable', 'string', 'max:3000'],
            'description' => ['required', 'string'],
            'status' => ['required', Rule::in(JobVacancy::STATUSES)],
            'expires_at' => ['nullable', 'date'],
            'is_featured' => ['nullable', 'boolean'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:15360'],
        ];
    }
}
