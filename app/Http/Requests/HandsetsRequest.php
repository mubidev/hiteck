<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class HandsetsRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name' => 'nullable|string|max:255',
            'brand' => 'nullable|string|max:255',
            'price_min' => 'nullable|string|min:0',
            'price_max' => 'nullable|string|min:0|gte:price_min',
            'features' => 'nullable|string|max:255',
            'per_page' => 'sometimes|integer|min:1|max:100'
        ];
    }

    /**
     * Get custom messages for validator errors.
     */
    public function messages(): array
    {
        return [
            'price_max.gte' => 'The maximum price must be greater than or equal to the minimum price.',
            'features.string' => 'Features must be a string.',
            'per_page.max' => 'Per page cannot exceed 100 items.'
        ];
    }
}
