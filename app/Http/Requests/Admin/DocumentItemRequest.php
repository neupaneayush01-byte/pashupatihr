<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class DocumentItemRequest extends FormRequest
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
        $isUpdate = $this->route('document') !== null;

        return [
            'title' => ['required', 'string', 'max:180'],
            'category' => ['required', Rule::in(['official_license', 'download', 'demand_letter'])],
            'description' => ['nullable', 'string', 'max:300'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:999'],
            'is_published' => ['nullable', 'boolean'],
            'file' => [$isUpdate ? 'nullable' : 'required', 'file', 'mimes:pdf,doc,docx,jpg,jpeg,png,webp', 'max:25600'],
        ];
    }
}
