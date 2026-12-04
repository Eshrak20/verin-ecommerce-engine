<?php

namespace App\Http\Requests\Api\V1\Auth;

use Closure;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Validator;

class UpdateProfileRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    /** @return array<string, list<string>> */
    public function rules(): array
    {
        return [
            'name' => ['sometimes', 'required', 'string', 'max:255'],
            'phone' => ['sometimes', 'nullable', 'string', 'max:30'],
            'avatar' => ['sometimes', 'required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'date_of_birth' => ['sometimes', 'nullable', 'date_format:Y-m-d', 'before_or_equal:today'],
            'gender' => ['sometimes', 'nullable', 'string', 'max:30'],
            'address_line_1' => ['sometimes', 'nullable', 'string', 'max:255'],
            'address_line_2' => ['sometimes', 'nullable', 'string', 'max:255'],
            'city' => ['sometimes', 'nullable', 'string', 'max:255'],
            'state' => ['sometimes', 'nullable', 'string', 'max:255'],
            'postal_code' => ['sometimes', 'nullable', 'string', 'max:30'],
            'country' => ['sometimes', 'nullable', 'string', 'max:255'],
            'email' => ['prohibited'],
            'password' => ['prohibited'],
            'roles' => ['prohibited'],
            'is_active' => ['prohibited'],
            'email_verified_at' => ['prohibited'],
            'user_id' => ['prohibited'],
            'metadata' => ['prohibited'],
        ];
    }

    /** @return list<Closure(Validator): void> */
    public function after(): array
    {
        return [
            function (Validator $validator): void {
                $fields = ['name', 'phone', 'avatar', 'date_of_birth', 'gender',
                    'address_line_1', 'address_line_2', 'city', 'state', 'postal_code', 'country'];

                if ($validator->errors()->isEmpty() && array_intersect($fields, array_keys($this->all())) === []) {
                    $validator->errors()->add('profile', 'Please provide at least one profile field to update.');
                }
            },
        ];
    }

    /** @return array<string, string> */
    public function messages(): array
    {
        return [
            'name.required' => 'Your name cannot be empty.',
            'avatar.required' => 'Please select a profile photo.',
            'avatar.image' => 'The profile photo must be an image.',
            'avatar.mimes' => 'The profile photo must be a JPG, JPEG, PNG, or WebP image.',
            'avatar.max' => 'The profile photo must be 5 MB or smaller.',
            'avatar.uploaded' => 'The profile photo could not be uploaded. Please try a smaller image.',
            'date_of_birth.date_format' => 'The date of birth must use the YYYY-MM-DD format.',
            'date_of_birth.before_or_equal' => 'The date of birth cannot be in the future.',
            'email.prohibited' => 'Email cannot be changed through the profile update API.',
            'password.prohibited' => 'Please use the change-password API to update your password.',
        ];
    }
}
