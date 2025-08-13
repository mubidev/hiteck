<?php

namespace App\Http\Requests\Handset;

use Illuminate\Foundation\Http\FormRequest;

class IndexHandsetRequest extends FormRequest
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
            'brand' => 'sometimes|string|max:255',
            'price_min' => 'sometimes|numeric|min:0',
            'price_max' => 'sometimes|numeric|min:0|gte:price_min',
            'features' => 'sometimes|array',
            'features.*' => 'string|max:255',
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
            'features.array' => 'Features must be an array.',
            'per_page.max' => 'Per page cannot exceed 100 items.'
        ];
    }
}
