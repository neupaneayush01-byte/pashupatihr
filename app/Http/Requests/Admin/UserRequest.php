<?php

namespace App\Http\Requests\Admin;

use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class UserRequest extends FormRequest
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
        $userId = $this->route('user')?->id;
        $role = $this->input('role', 'agent');
        $passwordRequired = ! $userId && $role !== 'agent';

        return [
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:150', Rule::unique('users', 'email')->ignore($userId)],
            'phone' => ['required', 'string', 'max:30', Rule::unique('users', 'phone')->ignore($userId)],
            'password' => [$passwordRequired ? 'required' : 'nullable', 'confirmed', Password::defaults()],
            'agent_pin' => ['nullable', 'digits_between:4,8'],
            'role' => ['required', Rule::in(User::ROLES)],
            'position_title' => ['nullable', 'string', 'max:100'],
            'status' => ['required', Rule::in(User::STATUSES)],
            'salary' => ['nullable', 'numeric', 'min:0', 'max:9999999'],
            'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:15360'],
        ];
    }
}
