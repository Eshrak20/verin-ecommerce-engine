<?php

namespace App\Http\Requests\Api\V1;

use Illuminate\Foundation\Http\FormRequest;

class StoreProductReviewRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    /** @return array<string, list<string>> */
    public function rules(): array
    {
        return [
            'rating' => ['required', 'integer', 'between:1,5'],
            'review' => ['required', 'string', 'max:5000'],

            'files' => ['sometimes', 'array', 'max:5'],
            'files.*' => [
                'required',
                'file',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:5120',
            ],
        ];
    }

    /** @return array<string, string> */
    public function messages(): array
    {
        return [
            'rating.required' => 'Please select a rating from 1 to 5 stars.',
            'rating.integer' => 'The rating must be a whole number from 1 to 5.',
            'rating.between' => 'The rating must be between 1 and 5 stars.',
            'review.required' => 'Please write your review.',
            'review.string' => 'The review must be text.',
            'review.max' => 'The review may not exceed 5000 characters.',
            'files.array' => 'Please upload images as a files array.',
            'files.max' => 'You may upload a maximum of 5 images.',
            'files.*.required' => 'Each uploaded image must be a valid file.',
            'files.*.image' => 'Each file must be an image.',
            'files.*.mimes' => 'Review images must be JPG, JPEG, PNG, or WebP files.',
            'files.*.max' => 'Each review image must be 5 MB or smaller.',
            'files.*.uploaded' => 'An image could not be uploaded. Please try again with a smaller file.',
        ];
    }
}
