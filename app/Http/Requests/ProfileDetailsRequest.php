<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class ProfileDetailsRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true; // route sudah dilindungi auth
    }

    protected function prepareForValidation(): void
    {
        $this->merge(['username' => strtolower((string) $this->input('username'))]);
    }

    public function rules(): array
    {
        return [
            'username' => [
                'required', 'between:3,30', 'regex:/^[a-z0-9_]+$/',
                \Illuminate\Validation\Rule::unique('profiles')->ignore($this->user()->id, 'user_id'),
            ],
            'bio' => ['nullable', 'string', 'max:160'],
            'avatar' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ];
    }
}
